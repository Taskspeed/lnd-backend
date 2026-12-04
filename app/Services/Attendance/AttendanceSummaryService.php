<?php

namespace App\Services\Attendance;

use App\Models\ARMS\Attendance;
use App\Models\ARMS\Tblevent;
use App\Models\Employee\NominatedEmployee;
use App\Models\Event\EventScheduleDateTime;
use Carbon\Carbon;
use Illuminate\Support\Collection;


class AttendanceSummaryService
{
    /**
     * Total earned hours ng employee sa lahat ng araw ng event.
     *
     * @return array{minutes: int, hours: float, text: string}
     */
    public function totalHours(int $nominatedEmployeeId): array
    {
        $employee = NominatedEmployee::findOrFail($nominatedEmployeeId);

        $minutes = (int) $this->summary($employee)
            ->sum(fn ($day) => $day['actual']['earned_hours']['minutes'] ?? 0);

        return [
            'minutes' => $minutes,
            'hours'   => round($minutes / 60, 2),
            'text'    => $this->formatMinutes($minutes)[1] ?? '0 mins',
        ];
    }

    /**
     * Attendance summary bawat araw (dating laman ng show()).
     */
    public function summary(NominatedEmployee $employee): Collection
    {
        // LND schedule (expected times)
       $schedules = EventScheduleDateTime::with([
        'nonAttendanceSubmission' => fn ($q) => $q->where('nominated_employee_id', $employee->id),
    ])
    ->where('event_schedule_id', $employee->event_schedule_id)
    ->orderBy('schedule_date')
    ->get();

        // ARMS events (2 rows per date: morning at afternoon)
        $arEvents = Tblevent::where('event_schedule_id', $employee->event_schedule_id)->get();

        // Lahat ng logs sa mga event na ito
        $allLogsForEvents = Attendance::whereIn('Event_ID', $arEvents->pluck('id'))->get();

        // Logs ng employee, naka-group by Event_ID at naka-sort by oras
        $attendances = $allLogsForEvents
            ->where('Controlno', $employee->control_no)
            ->groupBy('Event_ID')
            ->map(fn ($logs) => $logs
                ->sortBy(fn ($l) => Carbon::parse($l->Time)->format('H:i:s'))
                ->values()
            );

        return $schedules->map(function ($schedule) use ($arEvents, $attendances) {
            $scheduleDate = Carbon::parse($schedule->schedule_date)->format('Y-m-d');
                $isPastDay = Carbon::parse($scheduleDate)->endOfDay()->isPast();
                
            // Events ng ARMS para sa araw na ito
            $dayEvents = $arEvents->filter(
                fn ($e) => Carbon::parse($e->Event_date)->format('Y-m-d') === $scheduleDate
            );

            $morningEvent = $dayEvents->first(
                fn ($e) => Carbon::parse($e->Event_from)->hour < 12
            );
            $afternoonEvent = $dayEvents->first(
                fn ($e) => Carbon::parse($e->Event_from)->hour >= 12
            );

            // Collection ng logs bawat session
            $morningLogs   = $morningEvent   ? $attendances->get($morningEvent->id, collect())   : collect();
            $afternoonLogs = $afternoonEvent ? $attendances->get($afternoonEvent->id, collect()) : collect();

            $hasMorning   = $morningLogs->isNotEmpty();
            $hasAfternoon = $afternoonLogs->isNotEmpty();

            // Lahat ng logs ng araw na ito, sorted by oras
            $dayLogs = $morningLogs->concat($afternoonLogs)
                ->sortBy(fn ($l) => Carbon::parse($l->Time)->format('H:i:s'))
                ->values();

            $actualTimeIn  = $dayLogs->first()?->Time;
            $actualTimeOut = $dayLogs->count() > 1 ? $dayLogs->last()->Time : null;

            // Raw values para hindi maapektuhan ng TimeFormatCast
            $scheduledTimeInTo    = $schedule->getRawOriginal('time_in_to');
            $scheduledTimeOutFrom = $schedule->getRawOriginal('time_out_from');

            // Time in: late kung lumampas sa time_in_to
            [$isTimeInLate, $lateMinutes] = $this->computeLate($scheduledTimeInTo, $actualTimeIn);

            // Time out: early out kung bago mag time_out_from
            [$isEarlyOut, $earlyOutMinutes] = $this->computeEarlyOut($scheduledTimeOutFrom, $actualTimeOut);

            // Earned hours
            $earnedMinutes = $this->computeEarnedMinutes(
                $scheduledTimeInTo,
                $scheduledTimeOutFrom,
                $actualTimeIn,
                $actualTimeOut
            );

                    $hasTimeIn  = $actualTimeIn !== null;
                $hasTimeOut = $actualTimeOut !== null;

                $status = match (true) {
                    $hasTimeIn && $hasTimeOut => 'present',
                    $hasTimeIn || $hasTimeOut => 'partial',
                    default                   => 'absent',
                };
            $nonAttendee = $isPastDay && !$hasMorning && !$hasAfternoon;
            $submission = $schedule->nonAttendanceSubmission;
            return [
                'schedule_date_time_id' =>  $schedule->id,
                'schedule_date' => Carbon::parse($scheduleDate)->format('F d, Y'),
                'status'        => $status,
                'scheduled'     => [
                    'time_in_from'  => $schedule->time_in_from,
                    'time_in_to'    => $schedule->time_in_to,
                    'time_out_from' => $schedule->time_out_from,
                    'time_out_to'   => $schedule->time_out_to,
                ],
                'actual' => ($hasMorning || $hasAfternoon) ? [
                    'time_in'  => $actualTimeIn,
                    'time_out' => $actualTimeOut,
                    'earned_hours' => $earnedMinutes === null ? null : [
                        'minutes' => $earnedMinutes,
                        'hours'   => round($earnedMinutes / 60, 2),
                        'text'    => $this->formatMinutes($earnedMinutes)[1] ?? '0 mins',
                    ],
                ] : null,

                'is_time_in_late'   => $isTimeInLate,
                'time_in_late_text' => $this->formatMinutes($lateMinutes)[1],

                'is_early_out'      => $isEarlyOut,
                'early_out_text'    => $this->formatMinutes($earlyOutMinutes)[1],


                'non_attendance_submission' => $submission ? [
                    'employeeNonAttendanceId'           => $submission->id,
                    'is_submitted' => (bool) $submission->is_submitted,
                    'has_image'    => !empty($submission->image),
                ] : null,
            ];
        });
    }

    /**
     * Oras lang (H:i:s) ang kukunin para hindi maapektuhan ng date part.
     */
    private function toTimeOnly(?string $time): ?Carbon
    {
        if (!$time) {
            return null;
        }

        return Carbon::parse(Carbon::parse($time)->format('H:i:s'));
    }

    /**
     * @return array{0: bool|null, 1: int}
     */
    private function computeLate(?string $timeInTo, ?string $actualIn): array
    {
        $limit  = $this->toTimeOnly($timeInTo);
        $actual = $this->toTimeOnly($actualIn);

        if (!$limit || !$actual) {
            return [null, 0];
        }

        $isLate = $actual->gt($limit);

        return [$isLate, $isLate ? intdiv($actual->timestamp - $limit->timestamp, 60) : 0];
    }

    /**
     * @return array{0: bool|null, 1: int}
     */
    private function computeEarlyOut(?string $timeOutFrom, ?string $actualOut): array
    {
        $limit  = $this->toTimeOnly($timeOutFrom);
        $actual = $this->toTimeOnly($actualOut);

        if (!$limit || !$actual) {
            return [null, 0];
        }

        $isEarly = $actual->lt($limit);

        return [$isEarly, $isEarly ? intdiv($limit->timestamp - $actual->timestamp, 60) : 0];
    }

    /**
     * Earned minutes:
     *  - start = mas huli sa (actual time in, time_in_to)
     *  - end   = mas maaga sa (actual time out, time_out_from)
     * Null kung kulang ang data (walang time in o time out).
     */
    private function computeEarnedMinutes(
        ?string $timeInTo,
        ?string $timeOutFrom,
        ?string $actualIn,
        ?string $actualOut
    ): ?int {
        $scheduledIn  = $this->toTimeOnly($timeInTo);
        $scheduledOut = $this->toTimeOnly($timeOutFrom);
        $actualInC    = $this->toTimeOnly($actualIn);
        $actualOutC   = $this->toTimeOnly($actualOut);

        if (!$scheduledIn || !$scheduledOut || !$actualInC || !$actualOutC) {
            return null;
        }

        $start = $actualInC->gt($scheduledIn) ? $actualInC : $scheduledIn;
        $end   = $actualOutC->lt($scheduledOut) ? $actualOutC : $scheduledOut;

        return max(intdiv($end->timestamp - $start->timestamp, 60), 0);
    }

    /**
     * 80 => ['1:20', '1 hr 20 mins']
     * 30 => ['0:30', '30 mins']
     *  0 => ['0:00', null]
     */
    private function formatMinutes(int $minutes): array
    {
        if ($minutes <= 0) {
            return ['0:00', null];
        }

        $hours = intdiv($minutes, 60);
        $mins  = $minutes % 60;

        $clock = sprintf('%d:%02d', $hours, $mins);

        $parts = [];
        if ($hours > 0) {
            $parts[] = $hours . ' ' . ($hours === 1 ? 'hr' : 'hrs');
        }
        if ($mins > 0) {
            $parts[] = $mins . ' ' . ($mins === 1 ? 'min' : 'mins');
        }

        return [$clock, implode(' ', $parts)];
    }

    public function isNonAttendee(Collection $summary): bool
{
    if ($summary->isEmpty()) {
        return false;
    }

    $hasAnyActual = $summary->contains(fn ($day) => $day['actual'] !== null);

    $allDaysDone = $summary->every(
        fn ($day) => Carbon::parse($day['schedule_date'])->endOfDay()->isPast()
    );

    return !$hasAnyActual && $allDaysDone;
}
}