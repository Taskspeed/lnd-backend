<?php

namespace App\Services\Event\Request;

use App\Models\ARMS\Tblevent;
use App\Models\Employee\NominatedEmployee;
use App\Models\Event\Assessment\Assessment;
use App\Models\Event\Compentecy\EventCore;
use App\Models\Event\Compentecy\EventLeadership;
use App\Models\Event\Compentecy\EventTechnical;
use App\Models\Event\Event;
use App\Models\Event\EventDepartment;
use App\Models\Event\EventEmployeeTag;
use App\Models\Event\EventForm;
use App\Models\Event\EventSchedule;
use App\Models\Event\EventScheduleDateTime;
use App\Models\Event\Request\EventNominatedRequest;
use App\Models\Event\Request\EventRequest;
use App\Models\Event\Request\EventRequestSchedule;
use App\Models\RSP\vwActive;
use App\Traits\TimeFormat;
use Carbon\Carbon;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Throwable;

class EventRequestService
{
     use TimeFormat;
    private const INTERNAL_FILES = [
        'activity_design',
        'memo',
        'program_copy',
        'speaker_profile',
        'presentation',
        'pre_test_assessment',
        'post_test_assessment',
    ];

    private const EXTERNAL_FILES = [
        'invitation',
        'program_copy',
        'speaker_profile',
    ];

    public function eventRequest(array $validated, ?string $officeName): EventRequest
    {
        $isInternal = $validated['training_source'] === 'in-house';
        $fileFields = $isInternal ? self::INTERNAL_FILES : self::EXTERNAL_FILES;
        $paths = [];

        try {
            return DB::transaction(function () use ($validated, $officeName, $isInternal, $fileFields, &$paths) {
                $eventRequest = EventRequest::create([
                    ...Arr::except($validated, [...$fileFields, 'schedules']),
                    'office_name' => $officeName,
                    'status'      => 'Pending',
                ]);

                $eventRequest->eventScheduleRequest()->createMany($validated['schedules']);

                foreach ($fileFields as $field) {
                    $path = $validated[$field]->store("event-requests/{$eventRequest->id}", 'local');

                    if ($path === false) {
                        throw new RuntimeException("Failed to upload {$field}.");
                    }

                    $paths[$field] = $path;
                }

                $relation = $isInternal ? 'eventInternalRequest' : 'eventExternalRequest';
                $eventRequest->{$relation}()->create($paths);

                return $eventRequest->load($relation, 'eventScheduleRequest');

            });
        } catch (Throwable $e) {
            Storage::disk('local')->delete(array_values($paths));

            throw $e;
        }
    }

    public function deleteEventRequest(int $eventRequestedId, ?string $officeName): void
    {
        $eventRequest = EventRequest::find($eventRequestedId);

        if (!$eventRequest) {
            throw new \Exception('Event request not found.', 404);
        }

        if ($officeName !== null && $eventRequest->office_name !== $officeName) {
            throw new \Exception('You are not authorized to delete this event request.', 403);
        }

        if (strtolower((string) $eventRequest->status) === 'approved') {
            throw new \Exception('Approved event request cannot be deleted.', 422);
        }

        DB::transaction(function () use ($eventRequest) {
            $eventRequest->delete();
        });

        Storage::disk('local')->deleteDirectory("event-requests/{$eventRequest->id}");
    }

    public function eventListRequest(string $officeName)
    {
        return EventRequest::with('eventScheduleRequest')
            ->where('office_name', $officeName)
            ->get();
    }

    
    public function getEventListRequest()
    {
        return EventRequest::with('eventScheduleRequest')
            ->get();
    }

      // create event
    public function create(?array $validated, int $eventRequestedId)
    {

        return DB::transaction(function () use ($validated,$eventRequestedId) {


            // check if the event title already exists
            $event_title_name_exist = Event::where('title_name', $validated['title_name'])->first();

            if ($event_title_name_exist) {
                throw new \Exception('Event name already exists, not allowed to create a new one. Please add a new schedule.');
            }

            $event = Event::create([
                'title_name' => $validated['title_name'] ?? null,
            ]);

            if (!$event) {
                throw new \Exception('Failed to create event');
            }

            $event_request = EventRequest::find($eventRequestedId);

                  $event_request->update([
                        'status' => 'Approved'
                  ]);


            $schedule = EventSchedule::create([
                'event_id'              => $event->id,
                'venue_name'            => $validated['venue_name'] ?? null,
                'mode_name'             => $validated['mode_name'] ?? null,
                'qualifications'        => $validated['qualifications'] ?? null,
                'hours'                 => $validated['hours'] ?? null,
                'fee'                   => $validated['fee'] ?? null,
                'source_name'           => $validated['source_name'] ?? null,
                'type_name'             => $validated['type_name'] ?? null,
                'category_name'         => $validated['category_name'] ?? null,
                'conducted_by'          => $validated['conducted_by'] ?? null,
                'learning_intervention' => $validated['learning_intervention'] ?? null,
                'status'                => 'Created',
                'sync_to_arms'          => $validated['sync_to_arms'] ?? false,
                'form_open_date'          => $validated['form_open_date'] ?? null,
                'form_due_date'          => $validated['form_due_date'] ?? null,
                'sg_from'   => $validated['sg_from'] ?? null,
                'sg_to'  => $validated['sg_to'] ?? null,
                'is_assessment_open' => $validated['is_assessment_open'] ?? false,
            'training_classification' => $validated['training_classification']  ?? null,
            ]);

            // ---------- save into ARMS (Tblevent) ----------
            if (!empty($validated['sync_to_arms'])) {
                Log::info('ARMS sync started', ['title' => $validated['title_name']]);

                $savedCount = 0;

                foreach ($validated['DateTime'] ?? [] as $dateTime) {

                    // one row for morning, one row for afternoon (only if it has a value)
                     foreach ([['time_in_from', 'time_in_to'], ['time_out_from', 'time_out_to']] as [$in, $out]) {

                        if (empty($dateTime[$in]) && empty($dateTime[$out])) {
                            continue;
                        }

                        $slot = $in === 'morning_in' ? 'morning' : 'afternoon';

                        try {
                            $armsEvent = Tblevent::create([
                                'Event_name'   => $validated['title_name'],
                                'Event_date'   => $dateTime['schedule_date'] ?? null,
                                'Event_from'   => $this->toTime24($dateTime[$in] ?? null),
                                'Event_to'     => $this->toTime24($dateTime[$out] ?? null),
                                'Event_venue'  => $validated['venue_name'] ?? null,
                                'is_lnd_event'  => true,
                                'userid'       => 46,
                                'date_created' => now()->format('Y-m-d H:i:s'),
                                'event_schedule_id' =>   $schedule->id,
                            ]);

                            if ($armsEvent->exists) {
                                $savedCount++;
                                // Log::info('ARMS event saved', [
                                //     'id'   => $armsEvent->getKey(),
                                //     'date' => $dateTime['schedule_date'] ?? null,
                                //     'slot' => $slot,
                                // ]);
                            } else {
                                // Log::warning('ARMS event NOT saved', [
                                //     'date' => $dateTime['schedule_date'] ?? null,
                                //     'slot' => $slot,
                                // ]);
                            }
                        } catch (\Throwable $e) {
                            // Log::error('ARMS event failed', [
                            //     'error' => $e->getMessage(),
                            //     'date'  => $dateTime['schedule_date'] ?? null,
                            //     'slot'  => $slot,
                            // ]);
                            throw $e; // rollback the whole transaction
                        }
                    }
                }

                // Log::info('ARMS sync finished', ['rows_saved' => $savedCount]);
            }
            // ---------- end ARMS ----------

            EventCore::create([
                'event_schedule_id'             => $schedule->id,
                'delivering_service_excellence' => $validated['delivering_service_excellence'] ?? false,
                'exemplifying_integrity'        => $validated['exemplifying_integrity'] ?? false,
                'interpersonal_skills'          => $validated['interpersonal_skills'] ?? false,
            ]);

            EventTechnical::create([
                'event_schedule_id'     => $schedule->id,
                'planning_organizing'   => $validated['planning_organizing'] ?? false,
                'monitoring_evaluation' => $validated['monitoring_evaluation'] ?? false,
                'records_management'    => $validated['records_management'] ?? false,
                'partnering_networking' => $validated['partnering_networking'] ?? false,
                'process_management'    => $validated['process_management'] ?? false,
                'attention_details'     => $validated['attention_details'] ?? false,
            ]);

            EventLeadership::create([
                'event_schedule_id'                                      => $schedule->id,
                'managing_performance_coaching_results'                  => $validated['managing_performance_coaching_results'] ?? false,
                'building_collaborative_inclusive_working_relationships' => $validated['building_collaborative_inclusive_working_relationships'] ?? false,
                'thinking_strategically_creatively'                      => $validated['thinking_strategically_creatively'] ?? false,
                'problem_solving_decision_making'                        => $validated['problem_solving_decision_making'] ?? false,
            ]);


            foreach ($validated['employee'] ?? [] as $emp) {
                EventEmployeeTag::create([
                    'event_schedule_id' => $schedule->id,
                    'name'              => $emp['name'] ?? null,
                    'control_no'        => $emp['control_no'] ?? null,
                    'office'            => $emp['office'] ?? null,
                    'position'          => $emp['position'] ?? null,
                    'status'            => $emp['status'] ?? null,
                ]);
            }

            foreach ($validated['form'] ?? [] as $form) {
                EventForm::create([
                    'event_schedule_id'  => $schedule->id,
                    'form_name' => $form['form_name'] ?? null,
                ]);
            }


            foreach ($validated['office'] ?? [] as $office) {
                EventDepartment::create([
                    'event_schedule_id'   => $schedule->id,
                    'office_name'         => $office['office_name'] ?? null,
                    'number_of_attendees' => $office['number_of_attendees'] ?? 0,
                ]);
            }

            foreach ($validated['DateTime'] ?? [] as $dt) {
                $dateTime = EventScheduleDateTime::create([
                    'event_schedule_id' => $schedule->id,
                    'schedule_date'     => $dt['schedule_date'] ?? null,
                    'time_in_from'        => $dt['time_in_from'] ?? null,
                    'time_in_to'       => $dt['time_in_to'] ?? null,
                    'time_out_from'      => $dt['time_out_from'] ?? null,
                    'time_out_to'     => $dt['time_out_to'] ?? null,
                ]);

                foreach ($dt['speakers'] ?? [] as $speaker) {
                    $dateTime->speakers()->create([
                        'speaker_id' => $speaker['speaker_id'] ?? null,
                        'speaker_name' => $speaker['speaker_name'] ?? null,
                        'position'     => $speaker['position'] ?? null,
                        'agency'       => $speaker['agency'] ?? null,
                    ]);
                }
            }


            // Pre-test / Post-test assessments (max 1 each per schedule)
            foreach ($validated['assessment'] ?? [] as $a) {
                $assessment = Assessment::create([
                    'event_schedule_id' => $schedule->id,
                    'description'              => $a['description'],            // pre_test | post_test
                    'title'             => $a['title'] ?? null,
                    'passing_score'     => $a['passing_score'] ?? 0,
                ]);

                foreach ($a['questions'] ?? [] as $index => $q) {
                    $question = $assessment->questions()->create([
                        'question'      => $q['question'],
                        'question_type' => $q['question_type'],
                        'points'        => $q['points'] ?? 0,
                        'sort_order'    => $index + 1,
                    ]);

                    foreach ($q['options'] ?? [] as $option) {
                        $question->options()->create([
                            'option_text' => $option['option_text'],
                            'is_correct'  => $option['is_correct'] ?? false,
                        ]);
                    }
                }
            }


            // Notify office admins of each included office
            $officeNames = collect($validated['office'] ?? [])->pluck('office_name')->filter();

            if ($officeNames->isNotEmpty()) {
                $officeAdmins = \App\Models\User::whereIn('office', $officeNames)
                    ->role('office_admin')
                    ->get();

                if ($officeAdmins->isNotEmpty()) {
                    foreach ($officeAdmins as $admin) {
                        $admin->notify(new \App\Notifications\EventCreated($event, $schedule));
                    }
                } else {
                    Log::info('No office admins found for offices: ' . $officeNames->implode(', '));
                }
            }


            return $event->load(['schedule']);
        });
    }

    public function storeNominatedRequestEmployee(?array $validated, Authenticatable $user)
    {
        $employees = $validated['employee'];

        // 0. Kunin muna ang employee data para magamit ang pangalan sa error messages
        $controlNos = array_column($employees, 'control_no');

        $employeeData = vwActive::whereIn('ControlNo', $controlNos)
            ->get()
            ->keyBy('ControlNo');

        // pangalan ng employee; control_no lang ang fallback kung wala talaga sa view
        $nameOf = fn($controlNo) => $employeeData->get($controlNo)?->Name4
            ?? $employeeData->get($controlNo)?->name
            ?? $controlNo;

        // 1. Employee na wala sa employeeData
        foreach ($employees as $entry) {
            if (!$employeeData->has($entry['control_no'])) {
                throw new \Exception("Employee with control_no {$entry['control_no']} not found.", 404);
            }
        }

        // 2. Duplicates sa mismong request (parehong event_request_id at control_no)
        $seen = [];

        foreach ($employees as $entry) {
            $key = $entry['event_request_id'] . '-' . $entry['control_no'];
            if (isset($seen[$key])) {
                throw new \Exception(
                    "{$nameOf($entry['control_no'])} was submitted more than once for this event request.",
                    422
                );
            }
            $seen[$key] = true;
        }

        // 3. Duplicates na nasa database (bulk check)
        $existing = EventNominatedRequest::where(function ($query) use ($employees) {
            foreach ($employees as $entry) {
                $query->orWhere(function ($q) use ($entry) {
                    $q->where('event_request_id', $entry['event_request_id'])
                        ->where('control_no', $entry['control_no']);
                });
            }
        })->get(['event_request_id', 'control_no', 'full_name']);

        if ($existing->isNotEmpty()) {
            $names = $existing
                ->map(fn($e) => $e->full_name ?? $nameOf($e->control_no))
                ->unique()
                ->implode(', ');

            throw new \Exception("Already nominated for this event request: {$names}.", 422);
        }

        // 4. Bawal ma-nominate kung may Pending/Approved nomination na sa ibang event na pareho ang schedule_date
        $eventRequestIds = collect($employees)->pluck('event_request_id')->unique()->values();

        $datesByRequest = EventRequestSchedule::whereIn('event_request_id', $eventRequestIds)
            ->toBase() // walang casts, para raw string ang schedule_date
            ->get(['event_request_id', 'schedule_date'])
            ->groupBy('event_request_id')
            ->map(
                fn($rows) => $rows
                    ->map(fn($r) => Carbon::parse($r->schedule_date)->toDateString())
                    ->unique()
                    ->values()
            );

        // 4a. Check same-date conflict sa loob mismo ng request payload (ibang event_request_id pero parehong date)
        $seenDatesByEmployee = [];

        foreach ($employees as $entry) {
            $dates = $datesByRequest->get($entry['event_request_id'], collect());

            foreach ($dates as $date) {
                if (isset($seenDatesByEmployee[$entry['control_no']][$date])) {
                    $formattedDate = Carbon::parse($date)->format('F d, Y');
                    throw new \Exception(
                        "{$nameOf($entry['control_no'])} cannot be nominated to multiple event requests on {$formattedDate}.",
                        422
                    );
                }
                $seenDatesByEmployee[$entry['control_no']][$date] = true;
            }
        }

        foreach ($employees as $entry) {
            $dates = $datesByRequest->get($entry['event_request_id'], collect());

            if ($dates->isEmpty()) {
                continue;
            }

            // 4b. Conflict sa ibang EventRequest (event_nominated_request)
            $requestConflict = EventNominatedRequest::with(['eventRequest.eventScheduleRequest'])
                ->where('control_no', $entry['control_no'])
                ->where('event_request_id', '!=', $entry['event_request_id'])
                ->whereIn('nominate_status', ['Pending', 'Approved'])
                ->whereHas('eventRequest', function ($q) {
                    $q->where('status', '!=', 'Disapproved');
                })
                ->whereHas('eventRequest.eventScheduleRequest', function ($q) use ($dates) {
                    $q->whereIn(DB::raw('CAST(schedule_date AS DATE)'), $dates->all());
                })
                ->first();

            if ($requestConflict) {
                $conflictDates = $requestConflict->eventRequest->eventScheduleRequest
                    ->map(fn($d) => Carbon::parse($d->getRawOriginal('schedule_date'))->toDateString())
                    ->intersect($dates)
                    ->map(fn($d) => Carbon::parse($d)->format('F d, Y'))
                    ->implode(', ');

                $eventTitle = $requestConflict->eventRequest->title ?? 'another event request';

                throw new \Exception(
                    "{$nameOf($entry['control_no'])} is already nominated ({$requestConflict->nominate_status}) "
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

                $nominees[] = EventNominatedRequest::create([
                    'event_request_id' => $entry['event_request_id'],
                    'control_no'       => $entry['control_no'],
                    'designation'      => $data->Designation ?? null,
                    'status'           => $data->Status ?? null,
                    'full_name'        => $data->Name4 ?? null,
                    'sg'               => $data->Grades ?? null,
                    // 'level'            => $data->level ?? null,
                    'office'           => $user->sub_office ?? null,
                    'nominate_reason'  => $entry['nominate_reason'] ?? null,
                    'nominate_status'  => 'Pending',
                ]);
            }

            return $nominees;
        });
    }

}