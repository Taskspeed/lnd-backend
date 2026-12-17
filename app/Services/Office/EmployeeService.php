<?php

namespace App\Services\Office;

use App\Models\Employee\NominatedEmployee;
use App\Models\Event\Event;
use App\Models\Event\EventSchedule;
use App\Models\Event\EventScheduleDateTime;
use App\Models\LMS\LeaveApplication;
use App\Models\RSP\vwActive;
use App\Models\RSP\vwEmployee;
use App\Models\RSP\xPersonal;
use App\Models\User;
use App\Notifications\EmployeesNominatedNotification;
use Carbon\Carbon;
use Exception;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;

class EmployeeService
{

    public function create(?array $validated, Authenticatable $user)
    {
        $employees = $validated['employee'];

        // 0. Kunin muna ang employee data para magamit ang pangalan sa error messages
        $controlNos = array_column($employees, 'control_no');

        $employeeData = vwActive::whereIn('ControlNo', $controlNos)
            ->get()
            ->keyBy('ControlNo');

        // pangalan ng employee; control_no lang ang fallback kung wala talaga sa view
        $nameOf = fn($controlNo) => $employeeData->get($controlNo)?->name ?? $controlNo;

        // 1. Employee na wala sa vwEmployee
        foreach ($employees as $entry) {
            if (!$employeeData->has($entry['control_no'])) {
                throw new \Exception("Employee with control_no {$entry['control_no']} not found.", 404);
            }
        }

        // 2. Duplicates sa mismong request
        $seen = [];

        foreach ($employees as $entry) {
            $key = $entry['event_schedule_id'] . '-' . $entry['control_no'];
            if (isset($seen[$key])) {
                throw new \Exception(
                    "{$nameOf($entry['control_no'])} was submitted more than once for this schedule.",
                    422
                );
            }
            $seen[$key] = true;
        }

        // 3. Duplicates na nasa database (bulk check)
        $existing = NominatedEmployee::where(function ($query) use ($employees) {
            foreach ($employees as $entry) {
                $query->orWhere(function ($q) use ($entry) {
                    $q->where('event_schedule_id', $entry['event_schedule_id'])
                        ->where('control_no', $entry['control_no']);
                });
            }
        })->get(['event_schedule_id', 'control_no', 'full_name']);

        if ($existing->isNotEmpty()) {
            $names = $existing
                ->map(fn($e) => $e->full_name ?? $nameOf($e->control_no))
                ->unique()
                ->implode(', ');

            throw new \Exception("Already nominated for this schedule: {$names}.", 422);
        }

        // prevent nominate employee same schedule date 

        // 4. Bawal ma-nominate kung may Pending/Approved nomination na siya sa ibang schedule na pareho ang petsa

        // petsa ng bawat schedule na ino-nominate-an (Y-m-d)
        $scheduleIds = collect($employees)->pluck('event_schedule_id')->unique()->values();

        $datesBySchedule = EventScheduleDateTime::whereIn('event_schedule_id', $scheduleIds)
            ->toBase() // walang casts, para string ang schedule_date
            ->get(['event_schedule_id', 'schedule_date'])
            ->groupBy('event_schedule_id')
            ->map(
                fn($rows) => $rows
                    ->map(fn($r) => Carbon::parse($r->schedule_date)->toDateString())
                    ->unique()
                    ->values()
            );

        foreach ($employees as $entry) {
            $dates = $datesBySchedule->get($entry['event_schedule_id'], collect());

            if ($dates->isEmpty()) {
                continue;
            }

            $conflict = NominatedEmployee::with(['event', 'eventSchedule.scheduleDateTime'])
                ->where('control_no', $entry['control_no'])
                ->where('event_schedule_id', '!=', $entry['event_schedule_id'])
                ->whereIn('nominate_status', ['Pending', 'Approved'])
                ->whereHas('eventSchedule.scheduleDateTime', function ($q) use ($dates) {
                    $q->whereIn(DB::raw('CAST(schedule_date AS DATE)'), $dates->all());
                })
                ->first();

            if ($conflict) {
                // kunin ang mismong petsang nag-conflict para malinaw ang message
                $conflictDates = $conflict->eventSchedule->scheduleDateTime
                    ->map(fn($d) => Carbon::parse($d->getRawOriginal('schedule_date'))->toDateString())
                    ->intersect($dates)
                    ->map(fn($d) => Carbon::parse($d)->format('F d, Y'))
                    ->implode(', ');

                $eventTitle = $conflict->event->title_name ?? 'another event';

                throw new \Exception(
                    "{$nameOf($entry['control_no'])} is already nominated ({$conflict->nominate_status}) "
                        . "for \"{$eventTitle}\" on {$conflictDates}. An employee cannot attend two events on the same date.",
                    422
                );
            }
        }

        // 5. Insert sa loob ng transaction
        return DB::transaction(function () use ($employees, $employeeData, $user) {
            $nominees = [];

            foreach ($employees as $entry) {
                $data = $employeeData->get($entry['control_no']);

                $nominees[] = NominatedEmployee::create([
                    'event_id'          => $entry['event_id'],
                    'control_no'        => $entry['control_no'],
                    'designation'       => $data->Designation ?? null,
                    'status'            => $data->Status ?? null,
                    'full_name'         => $data->Name4 ?? null,
                    'sg'                => $data->Grades ?? null,
                    // 'level'             => $data->level ?? null,
                    'office'            => $user->sub_office ?? null,
                    'nominate_reason'   => $entry['nominate_reason'] ?? null,
                    'event_schedule_id' => $entry['event_schedule_id'],
                    'nominate_status'   => 'Pending',
                ]);
            }

            $this->notifyHrAdmins($nominees, $user);

            return $nominees;
        });
    }
    // public function create(?array $validated, Authenticatable $user)
    // {
    //     $employees = $validated['employee'];

    //     // 1. Check for duplicates within the submitted request itself
    //     $seen = [];
    //     foreach ($employees as $entry) {
    //         $key = $entry['event_schedule_id'] . '-' . $entry['control_no'];
    //         if (isset($seen[$key])) {
    //             throw new \Exception(
    //                 "Duplicate entry in request: control_no {$entry['control_no']} for event_schedule_id {$entry['event_schedule_id']} was submitted more than once.",
    //                 422
    //             );
    //         }
    //         $seen[$key] = true;
    //     }

    //     // 2. Check for duplicates already existing in the database (bulk check)
    //     $existing = NominatedEmployee::where(function ($query) use ($employees) {
    //         foreach ($employees as $entry) {
    //             $query->orWhere(function ($q) use ($entry) {
    //                 $q->where('event_schedule_id', $entry['event_schedule_id'])
    //                     ->where('control_no', $entry['control_no']);
    //             });
    //         }
    //     })->get(['event_schedule_id', 'control_no']);

    //     if ($existing->isNotEmpty()) {
    //         $first = $existing->first();
    //         throw new \Exception(
    //             "Employee with control_no {$first->control_no} is already nominated for this schedule.",
    //             422
    //         );
    //     }

    //     // 3. Insert inside a transaction
    //     return DB::transaction(function () use ($employees, $user) {
    //         $controlNos = array_column($employees, 'control_no');

    //         $employeeData = vwEmployee::whereIn('ControlNo', $controlNos)
    //             ->get()
    //             ->keyBy('ControlNo');

    //         $nominees = [];
    //         foreach ($employees as $entry) {
    //             $data = $employeeData->get($entry['control_no']);

    //             if (!$data) {
    //                 throw new \Exception("Employee with control_no {$entry['control_no']} not found.", 404);
    //             }

    //             $nominees[] = NominatedEmployee::create([
    //                 'event_id'          => $entry['event_id'],
    //                 'control_no'        => $entry['control_no'],
    //                 'designation'       => $data->position ?? null,
    //                 'status'            => $data->status ?? null,
    //                 'full_name'         => $data->name ?? null,
    //                 'sg'                => $data->sg ?? null,
    //                 'level'             => $data->level ?? null,
    //                 'office'            => $user->office ?? null,
    //                 'nominate_reason'   => $entry['nominate_reason'] ?? null,
    //                 'event_schedule_id' => $entry['event_schedule_id'],
    //                 'nominate_status'   => 'Pending', // default pending
    //             ]);
    //         }
    //         $this->notifyHrAdmins($nominees, $user);
    //         return $nominees;
    //     });
    // }

    protected function notifyHrAdmins(array $nominees, Authenticatable $user): void
    {
        try {
            $hrAdmins = User::role('hr_admin')->get();

            if ($hrAdmins->isEmpty()) {
                return;
            }

            // Isang notification kada schedule, hindi kada empleyado
            collect($nominees)
                ->groupBy('event_schedule_id')
                ->each(function ($group, $scheduleId) use ($hrAdmins, $user) {
                    Notification::send($hrAdmins, new EmployeesNominatedNotification(
                        eventId: (int) $group->first()->event_id,
                        scheduleId: (int) $scheduleId,
                        office: $user->office ?? null,
                        count: $group->count(),
                        nominatedBy: $user->name ?? null,
                    ));
                });
        } catch (\Throwable $e) {
            // Hindi dapat pumalya ang nomination kapag pumalya ang notification
            Log::warning('Failed to notify hr_admin: ' . $e->getMessage());
        }
    }

    //pending 
    public function update(int $nominatedId, array $validated, Authenticatable $user)
    {
        $nominee = NominatedEmployee::findOrFail($nominatedId);

        // Check kung may ibang record (maliban dito) na may parehong event_id + control_no
        $exists = NominatedEmployee::where('event_id', $validated['event_id'])
            ->where('control_no', $validated['control_no'])
            ->where('id', '!=', $nominatedId)
            ->exists();

        if ($exists) {
            throw new \Exception(
                "Employee with control_no {$validated['control_no']} is already nominated for this event.",
                422
            );
        }

        return DB::transaction(function () use ($nominee, $validated) {
            $nominee->update([
                'event_id'   => $validated['event_id'],
                'control_no' => $validated['control_no'],
            ]);

            return $nominee;
        });
    }

    public function remove(int $nominatedEmployeeId)
    {
        $employee = NominatedEmployee::find($nominatedEmployeeId);

        if (!$employee) {
            throw new \Exception('Nominated employee not found.');
        }

        $employee->delete();

        return $employee;
    }

    // for nomination
    public function employeeListForNomination(
        string $trainingName,
        Authenticatable $user,
        ?int $sgFrom = null,
        ?int $sgTo = null
    ) {
        // sg_from lang = iisang SG; sg_to lang = iisang SG din
        if ($sgFrom !== null && $sgTo === null) {
            $sgTo = $sgFrom;
        } elseif ($sgFrom === null && $sgTo !== null) {
            $sgFrom = $sgTo;
        }

        // kung baliktad ang pagkakalagay, ayusin
        if ($sgFrom !== null && $sgTo !== null && $sgFrom > $sgTo) {
            [$sgFrom, $sgTo] = [$sgTo, $sgFrom];
        }

        return vwActive::with(['xTraining' => function ($query) use ($trainingName) {
            $query->select('ControlNo', 'training', 'Dates', 'NumHours', 'Conductor', 'DateFrom', 'DateTo', 'Type')
                ->where('training', $trainingName);
        }])
            ->select('ControlNo', 'name4', 'Office','Divisions','Designation', 'Status', 'Grades')
            ->where('office', $user->office)
            // ->where('Divisions', $user->division)
            ->when(
                filled($user->division),
                fn($q) => $q->where('Divisions', $user->division)
            )
            ->when(
                $sgFrom !== null && $sgTo !== null,
                fn($q) => $q->whereBetween('sg', [$sgFrom, $sgTo])
            )
            ->get()
            ->map(function ($emp) {
                $emp->trainingCount = $emp->xTraining->count();
                $emp->isAlreadyTrained = $emp->trainingCount > 0;
                return $emp;
            });
    }

    public function editReason(array $validated, int $nominatedEmployeeId)
    {

        $employee = NominatedEmployee::find($nominatedEmployeeId);


        if (!$employee) {
            throw new \Exception('Employee not found', 404);
        }

        $employee->update([
            'nominate_reason' => $validated['nominate_reason'],
        ]);

        return $employee;
    }


    public function getEmployeePhoto(string $controlNo): ?array
    {
        $path = xPersonal::where('ControlNo', $controlNo)->value('Pics');

        if (!$path || !is_file($path)) {
            return null;
        }

        $contents = file_get_contents($path);

        if ($contents === false) {
            return null;
        }

        return [
            'contents' => $contents,
            'mime'     => mime_content_type($path) ?: 'image/jpeg',
        ];
    }

    // Mga status na bibilangin bilang conflict
    private const ACTIVE_LEAVE_STATUSES = ['APPROVED', 'PENDING_HR'];

    /**
     * I-check kung may leave ang employee na tumatama sa mga date ng training.
     *
     * @return array{has_conflict: bool, matched_dates: array, conflicts: array, message: string}
     */
    public function checker(array $validated): array
    {
        // Walang duplicate sa mga ipinadala
        $requestedDates = array_values(array_unique($validated['schedule_date']));

        $leaves = LeaveApplication::where('employee_control_no', $validated['control_no'])
            ->whereIn('status', self::ACTIVE_LEAVE_STATUSES)
            ->get();

        $conflicts    = [];
        $matchedDates = [];

        foreach ($leaves as $leave) {
            // Kung naka-cast na array sa model, array na ito; kung hindi, JSON string
            $leaveDates = $leave->selected_dates;
            if (is_string($leaveDates)) {
                $leaveDates = json_decode($leaveDates, true) ?? [];
            }

            // Mga date na nasa request AT nasa leave
            $overlap = array_values(array_intersect($requestedDates, $leaveDates));

            if (!empty($overlap)) {
                $matchedDates = array_merge($matchedDates, $overlap);
                $conflicts[]  = [
                    'leave'         => $leave,
                    'matched_dates' => $overlap,
                ];
            }
        }

        $matchedDates = array_values(array_unique($matchedDates));
        sort($matchedDates);

        $hasConflict = !empty($conflicts);

        // Pangalan galing sa conflicting leave; kung wala, "The employee"
        $employeeName = collect($conflicts)->first()['leave']->employee_name
            ?? $leaves->first()?->employee_name
            ?? 'The employee';

        if ($hasConflict) {
            $leaveStatuses = collect($conflicts)
                ->map(fn($c) => $c['leave']->status)
                ->unique()
                ->values()
                ->implode(', ');

            $message = "{$employeeName} cannot be nominated because the employee has an existing leave application ({$leaveStatuses}) that conflicts with the scheduled training dates. If the employee wishes to attend the training, the leave application must first be cancelled. Please inform the employee and coordinate with HR.";
        } else {
            $message = "No conflicting leave application was found for {$employeeName}. The employee is eligible for training nomination.";
        }

        return [
            'has_conflict'  => $hasConflict,
            'matched_dates' => $matchedDates,
            'conflicts'     => $conflicts,
            'message'       => $message,
        ];
    }
}
