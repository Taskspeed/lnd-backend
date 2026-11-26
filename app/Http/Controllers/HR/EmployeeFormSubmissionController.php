<?php

namespace App\Http\Controllers\HR;

use App\Http\Controllers\Controller;
use App\Models\Employee\NominatedEmployee;
use App\Models\Event\EmployeeFormSubmission;
use App\Models\Event\Event;
use App\Models\Event\EventSchedule;
use App\Services\HR\Submission\EmployeeSubmissionService;
use App\Traits\ApiResponseTrait;
use App\Traits\FormatsDateRanges;
use Illuminate\Http\Request;

class EmployeeFormSubmissionController extends Controller
{

    use ApiResponseTrait;
    use FormatsDateRanges;

    protected EmployeeSubmissionService $employeeSubmissionService;

    public function __construct(EmployeeSubmissionService $employeeSubmissionService)
    {
        $this->employeeSubmissionService = $employeeSubmissionService;
    }

    /**
     * Display a listing of the resource.
     */
   public function index(Request $request)
{
    $validated = $request->validate([
        'control_no'        => ['required', 'string'],
        'event_id'          => ['required', 'integer'],
        'event_schedule_id' => ['required', 'integer'],
    ]);

    $schedule = EventSchedule::select('id', 'event_id', 'form_due_date')
        ->where('event_id', $validated['event_id'])
        ->findOrFail($validated['event_schedule_id']);

    $imageOnly = fn ($query) => $query
        ->select('id', 'employee_form_submission_id', 'image')
        ->whereNotNull('image')
        ->where('image', '<>', '');

    $relations = [
        'learningApplicationMonitoring',
        'learningApplicationPlan',
        'evaluationInstrument',
        'learningImplementation',
        'learnerProgress',
        'trainingEvaluationSpeaker',
    ];

    $list = EmployeeFormSubmission::with(array_fill_keys($relations, $imageOnly))
        ->where('control_no', $validated['control_no'])
        ->where('event_id', $validated['event_id'])
        ->where('event_schedule_id', $validated['event_schedule_id'])
        ->get()
        ->map(function ($s) use ($schedule, $relations) {
            $s->setRelation('eventSchedule', $schedule);

            $record = $s->formRecord();

            $data = $s->makeHidden(array_merge(['eventSchedule'], $relations))->toArray();

            $data['form_record_id'] = $record?->id;
            $data['image']          = $record?->image;   // null kung wala pang na-upload

            return $data;
        });

    return $this->successMessage($list, 'Fetch success list of employee submission', 200);
}
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request)
    {
        $controlNo = $request->input('control_no');
        $formName = $request->input('form_name');
        $eventScheduleId = $request->input('event_schedule_id');

        try {
            $result = $this->employeeSubmissionService->showEmployeeFormSubmitted(
                $controlNo,
                $formName,
                $eventScheduleId
            );

            return $this->successMessage($result, 'Success', 200);
        } catch (\Exception $e) {
            return $this->errorMessage($e->getMessage(), 404);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, int $employeeFormSubmissionId)
    {
        //
        $validated = $request->validate([
            'status' => 'required|in:Returned,Approved',
            'remarks' => 'nullable|string'
        ]);

        try {
            $result = $this->employeeSubmissionService->updateSubmission($validated, $employeeFormSubmissionId);

            return $this->successMessage($result, 'success updated', 200);
        } catch (\Exception $e) {
            return $this->errorMessage($e->getMessage(), 404);
        }
    }


    public function listOfEmployeeSubmitted(Request $request, int $scheduleId)
    {
        $perPage = $request->input('per_page', 10);
        $office  = $request->filled('office') ? trim($request->query('office')) : null; // optional
        $formStatus        = $request->query('form_status');         // complete | incomplete
        $certificateStatus = $request->query('certificate_issued');  // issued | pending
        $data = $this->employeeSubmissionService->submitted($perPage, $request, $scheduleId, $office, $formStatus, $certificateStatus);

        return $this->successMessage($data, 'list of employee form submitted', 200);
    }


    // public function listOfEventParticipants(Request $request)
    // {
    //     $perPage = min((int) $request->input('per_page', 10), 100);
    //     $search  = trim((string) $request->input('search', ''));
    //     $computedStatus        = $request->query('schedule_status');         // complete | incomplete
    //     $year        = $request->query('year');  
    //     $month        = $request->query('month');  

    //     $schedules = EventSchedule::select('id', 'event_id')
    //         ->with(['event', 'scheduleDateTime'])
    //         ->withCount([
    //             'nominatedEmployee as participants_count' => fn($q) => $q->where('nominate_status', 'Approved'),
    //             'nominatedEmployee as certificates_issued_count' => fn($q) => $q->where('certificate_issued', true),
    //         ])
    //         ->when($search !== '', function ($query) use ($search) {
    //             $query->whereHas('event', function ($q) use ($search) {
    //                 $q->where('title_name', 'like', "%{$search}%");
    //             });
    //         })
    //         ->orderByDesc('id')
    //         ->paginate($perPage)
    //         ->withQueryString() // keeps per_page and search in the page links
    //         ->through(function ($schedule) {
    //             $schedule->schedule_date_range = $this->formatDateRanges($schedule->scheduleDateTime);
    //             $schedule->unsetRelation('scheduleDateTime');
    //             return $schedule;
    //         });

    //     return $this->successMessage($schedules, 'success fetch', 200);
    // }
    public function listOfEventParticipants(Request $request)
    {
        $perPage = min((int) $request->input('per_page', 10), 100);
        $search  = trim((string) $request->input('search', ''));
        $status  = $request->query('schedule_status'); // up-coming | ongoing | complete
        $year    = $request->query('year');            // e.g. 2026
        $month   = $request->query('month');           // 1-12
        $today   = now()->toDateString();

        $schedules = EventSchedule::select('id', 'event_id')
            ->with(['event', 'scheduleDateTime'])
            ->withCount([
                'nominatedEmployee as participants_count' => fn($q) => $q->where('nominate_status', 'Approved'),
                'nominatedEmployee as certificates_issued_count' => fn($q) => $q->where('certificate_issued', true),
            ])
            ->when($search !== '', function ($query) use ($search) {
                $query->whereHas('event', fn($q) => $q->where('title_name', 'like', "%{$search}%"));
            })

            // Year / Month: both conditions must match the SAME date row
            ->when($year || $month, function ($query) use ($year, $month) {
                $query->whereHas('scheduleDateTime', function ($d) use ($year, $month) {
                    $d->when($year, fn($q) => $q->whereYear('schedule_date', (int) $year))
                        ->when($month, fn($q) => $q->whereMonth('schedule_date', (int) $month));
                });
            })

            // Schedule status
            ->when($status, function ($query) use ($status, $today) {
                match ($status) {
                    // all dates are in the future
                    'up-coming' => $query->whereHas('scheduleDateTime')
                        ->whereDoesntHave('scheduleDateTime', fn($d) => $d->whereDate('schedule_date', '<=', $today)),

                    // has a date today or earlier AND a date today or later
                    'ongoing' => $query
                        ->whereHas('scheduleDateTime', fn($d) => $d->whereDate('schedule_date', '<=', $today))
                        ->whereHas('scheduleDateTime', fn($d) => $d->whereDate('schedule_date', '>=', $today)),

                    // all dates are in the past
                    'complete' => $query->whereHas('scheduleDateTime')
                        ->whereDoesntHave('scheduleDateTime', fn($d) => $d->whereDate('schedule_date', '>=', $today)),

                    default => null,
                };
            })

            ->orderByDesc('id')
            ->paginate($perPage)
            ->withQueryString() // keeps per_page, search, and the new filters in page links
            ->through(function ($schedule) {
                $schedule->schedule_date_range = $this->formatDateRanges($schedule->scheduleDateTime);
                $schedule->unsetRelation('scheduleDateTime');
                return $schedule;
            });

        return $this->successMessage($schedules, 'success fetch', 200);
    }

    // get the event information for submission
    public function eventDetails(int $eventId, int $eventScheduleId)
    {
        $event = Event::with([
            // 'form',
            'schedule' => function ($query) use ($eventId, $eventScheduleId) {
                $query->with([
                    // 'speaker',
                   'scheduleDateTime.speakers',
                    'office',
                    'eventCore',
                    'eventTechnical',
                    'eventLeadership',
                    'assessments'
                ])
                    ->where('event_id', $eventId)
                    ->where('id', $eventScheduleId);
            },
        ])->find($eventId);

        if (!$event) {
            throw new \Exception('Event not found');
        }

        foreach ($event->schedule as $schedule) {
            // Office counts: query lang ang counts, hindi na isasama ang buong nominated employees sa response
            $counts = $schedule->nominatedEmployee()
                ->where('nominate_status', 'Approved')
                ->selectRaw('office, COUNT(*) as total')
                ->groupBy('office')
                ->pluck('total', 'office');

            foreach ($schedule->office as $office_row) {
                $office_row->employee_nominated = (int) $counts->get($office_row->office_name, 0);
            }
        }
        return $this->successMessage($event, 'Fetch Event schedule', 200);
    }

    //    public function summarySu(Request $request, int $scheduleId)
    // {
    //     $office  = $request->filled('office') ? trim($request->query('office')) : null; // optional
    //     $formStatus        = $request->query('form_status');         // complete | incomplete
    //     $certificateStatus = $request->query('certificate_issued');  // issued | pending
    //     $data = $this->employeeSubmissionService->summary($request, $scheduleId, $office, $formStatus, $certificateStatus);

    //     return $this->successMessage($data, 'list of employee form submitted', 200);
    // }

}
