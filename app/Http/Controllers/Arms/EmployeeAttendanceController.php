<?php

namespace App\Http\Controllers\Arms;

use App\Http\Controllers\Controller;
use App\Models\ARMS\Attendance;
use App\Models\ARMS\Tblevent;
use App\Models\Employee\NominatedEmployee;
use App\Models\Event\EventScheduleDateTime;
use App\Traits\ApiResponseTrait;
use Carbon\Carbon;

class EmployeeAttendanceController extends Controller
{
    use ApiResponseTrait;

    public function show(int $nominatedEmployeeId)
    {
        $employee = NominatedEmployee::findOrFail($nominatedEmployeeId);

        // LND schedule (expected times)
        $schedules = EventScheduleDateTime::where('event_schedule_id', $employee->event_schedule_id)
            ->orderBy('schedule_date')
            ->get();

        // ARMS events (2 rows per date: morning at afternoon)
        $arEvents = Tblevent::where('event_schedule_id', $employee->event_schedule_id)->get();

        // Lahat ng logs sa mga event na ito
        $allLogsForEvents = Attendance::whereIn('Event_ID', $arEvents->pluck('id'))->get();

        // Logs ng employee, naka-group by Event_ID at naka-sort by oras
        // (una = in, huli = out kung higit sa isa ang log)
        $attendances = $allLogsForEvents
            ->where('Controlno', $employee->control_no)
            ->groupBy('Event_ID')
            ->map(fn ($logs) => $logs
                ->sortBy(fn ($l) => Carbon::parse($l->Time)->format('H:i:s'))
                ->values()
            );

        $attendanceSummary = $schedules->map(function ($schedule) use ($arEvents, $attendances) {
            $scheduleDate = Carbon::parse($schedule->schedule_date)->format('Y-m-d');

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

            $actualMorningIn    = $morningLogs->first()?->Time;
            $actualMorningOut   = $morningLogs->count() > 1 ? $morningLogs->last()->Time : null;
            $actualAfternoonIn  = $afternoonLogs->first()?->Time;
            $actualAfternoonOut = $afternoonLogs->count() > 1 ? $afternoonLogs->last()->Time : null;

            // Raw values para hindi maapektuhan ng TimeFormatCast
            $scheduledMorningIn   = $schedule->getRawOriginal('morning_in');
            $scheduledAfternoonIn = $schedule->getRawOriginal('afternoon_in');

            [$isLateMorning, $lateMinutesMorning] =
                $this->computeLate($scheduledMorningIn, $actualMorningIn);

            [$isLateAfternoon, $lateMinutesAfternoon] =
                $this->computeLate($scheduledAfternoonIn, $actualAfternoonIn);

            // Dito dapat ang formatLate(), nasa show() at hindi sa computeLate()
            [$lateMorningFormatted, $lateMorningText]     = $this->formatLate($lateMinutesMorning);
            [$lateAfternoonFormatted, $lateAfternoonText] = $this->formatLate($lateMinutesAfternoon);

            $hasMorning   = $morningLogs->isNotEmpty();
            $hasAfternoon = $afternoonLogs->isNotEmpty();

            $status = match (true) {
                $hasMorning && $hasAfternoon => 'present',
                $hasMorning || $hasAfternoon => 'partial',
                default                      => 'absent',
            };

            return [
                'schedule_date' => Carbon::parse($scheduleDate)->format('F d, Y'),
                'status'        => $status,
                'scheduled'     => [
                    'morning_in'    => $schedule->morning_in,
                    'morning_out'   => $schedule->morning_out,
                    'afternoon_in'  => $schedule->afternoon_in,
                    'afternoon_out' => $schedule->afternoon_out,
                ],
                'actual' => ($hasMorning || $hasAfternoon) ? [
                    'morning_in'    => $actualMorningIn,
                    'morning_out'   => $actualMorningOut,
                    'afternoon_in'  => $actualAfternoonIn,
                    'afternoon_out' => $actualAfternoonOut,
                    'remarks'       => [
                        'morning'   => $morningLogs->first()?->Remarks,
                        'afternoon' => $afternoonLogs->first()?->Remarks,
                    ],
                ] : null,
                'is_late_morning'          => $isLateMorning,
                // 'late_minutes_morning'     => $lateMinutesMorning,
                // 'late_morning_formatted'   => $lateMorningFormatted,
                'late_morning_text'        => $lateMorningText,
                'is_late_afternoon'        => $isLateAfternoon,
                // 'late_minutes_afternoon'   => $lateMinutesAfternoon,
                // 'late_afternoon_formatted' => $lateAfternoonFormatted,
                'late_afternoon_text'      => $lateAfternoonText,
            ];
        });

        return $this->successMessage(
            ['attendance_summary' => $attendanceSummary],
            'success',
            200
        );
    }

    /**
     * @return array{0: bool|null, 1: int}
     */
    private function computeLate(?string $scheduledTime, ?string $actualTime): array
    {
        // Walang log = hindi masasabing late
        if (!$scheduledTime || !$actualTime) {
            return [null, 0];
        }

        $scheduled = Carbon::parse($scheduledTime);
        $actual    = Carbon::parse($actualTime);

        $isLate = $actual->gt($scheduled);

        return [$isLate, $isLate ? $scheduled->diffInMinutes($actual) : 0];
    }

    /**
     * 80 => ['1:20', '1 hr 20 mins']
     * 30 => ['0:30', '30 mins']
     *  0 => ['0:00', null]
     */
    private function formatLate(int $minutes): array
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
}