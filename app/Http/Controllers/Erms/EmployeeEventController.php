<?php

namespace App\Http\Controllers\Erms;

use App\Http\Controllers\Controller;
use App\Models\Employee\NominatedEmployee;
use App\Models\Event\Assessment\AssessmentAnswer;
use App\Models\Event\EmployeeFormSubmission;
use App\Models\Event\Event;
use App\Models\Event\EventForm;
use App\Models\Event\EventSchedule;
use App\Models\Forms\LAMR\LearningApplicationMonitoringForm;
use App\Models\Forms\LAP\LearningApplicationPlanForm;
use App\Models\Forms\LES\EvaluationInstrument;
use App\Models\Forms\LIR\LearningImplementationForm;
use App\Models\Forms\LPR\LearnerProgressForm;
use App\Models\Forms\RSE\TrainingEvaluationSpeakers;
use App\Traits\ApiResponseTrait;
use App\Traits\FormatsDateRanges;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class EmployeeEventController extends Controller
{

    use ApiResponseTrait;
    use FormatsDateRanges;

    // need to optimize later on

    private const EVENT_FORMS = [
        'Learner Progress Report'                => LearnerProgressForm::class,
        'Learning Application Plan'              => LearningApplicationPlanForm::class,
        'Learning Implementation Report'         => LearningImplementationForm::class,
        'Learning Application Monitoring Report' => LearningApplicationMonitoringForm::class,
        'Resources Speaker Evaluation Form'      => TrainingEvaluationSpeakers::class,
        'Level 1 Evaluation Instrument'          => EvaluationInstrument::class,
    ];
    // get the list of event of employee
    public function index(Request $request, string $controlNo)
    {
        $perPage = (int) $request->input('per_page', 10);

        $employee = NominatedEmployee::where('nominate_status', 'Approved')
            ->where('control_no', $controlNo)
            ->with('event.schedule.scheduleDateTime')
            ->select('id','event_id', 'control_no', 'office')
            ->orderByDesc('event_id') // stable ordering, palitan kung iba ang gusto mong sort
            ->paginate($perPage);

        // attach computed date range per schedule
        $employee->getCollection()->each(function ($nominated) {
            $nominated->event?->schedule->each(function ($schedule) {
                $schedule->schedule_date_range = $this->formatDateRanges($schedule->scheduleDateTime);
                $schedule->unsetRelation('scheduleDateTime');
            });
        });

        return $this->successMessage($employee, 'Employeee list of event', 200);
    }

public function show(int $eventId, int $eventScheduleId, string $controlNo)
    {
        $employee = NominatedEmployee::with(['event' => function ($query) use ($eventScheduleId) {
            $query->with(['schedule' => function ($query) use ($eventScheduleId) {
                $query->where('id', $eventScheduleId)
                    ->with(['scheduleDateTime', 'assessments', 'form']);
            }]);
        }])
            ->select('id', 'event_id', 'control_no', 'office')
            ->where('control_no', $controlNo)
            ->where('event_id', $eventId)
            ->first();

        if (!$employee) {
            return $this->errorMessage('Employee event not found', 404);
        }

        // ito ang binabasa ng frontend
        $employee->nominated_employee_id = $employee->id;

        // due date lang ang kailangan para sa late/early; isang query lang para sa lahat ng submission
        $dueSchedule = EventSchedule::select('id', 'form_due_date')->findOrFail($eventScheduleId);

        $submissions = EmployeeFormSubmission::where('control_no', $controlNo)
            ->where('event_id', $eventId)
            ->where('event_schedule_id', $eventScheduleId)
            ->get()
            ->each(fn ($s) => $s->setRelation('eventSchedule', $dueSchedule));

        // forms ay nasa schedule na, hindi na sa event
        $totalRequired  = EventForm::where('event_schedule_id', $eventScheduleId)->count();
        $totalSubmitted = $submissions->count();

        $employee->forms_summary = [
            'total_required'                => $totalRequired,
            'total_submitted'               => $totalSubmitted,
            'remaining_form_need_to_submit' => max($totalRequired - $totalSubmitted, 0),
            'approved'                      => $submissions->where('status', 'Approved')->count(),
            'pending'                       => $submissions->where('status', 'Pending')->count(),
            'returned'                      => $submissions->where('status', 'Returned')->count(),
        ];

        $recordIds = [];
        foreach ($submissions->groupBy('form_name') as $formName => $group) {
            $model = self::EVENT_FORMS[$formName] ?? null;
            if (!$model) continue;

            // keyBy submission id para makuha buong record (id + image)
            $recordIds[$formName] = $model::whereIn('employee_form_submission_id', $group->pluck('id'))
                ->get(['id', 'employee_form_submission_id', 'image'])
                ->keyBy('employee_form_submission_id');
        }

        $employee->submitted_forms = $submissions->map(function ($sub) use ($recordIds) {
            $record = $recordIds[$sub->form_name][$sub->id] ?? null;

            return [
                'employee_form_submission_id' => $sub->id,
                'form_name'                   => $sub->form_name,
                'status'                      => $sub->status,
                'submitted_at'                => $sub->submitted_at,
                'remarks'                     => $sub->remarks,
                'form_record_id'              => $record?->id,
                'image'                       => $record?->image
                    ? (str_starts_with($record->image, 'http')
                        ? $record->image
                        : asset('storage/' . $record->image))
                    : null,

                // late / early (galing sa accessors ng EmployeeFormSubmission)
                'is_late'               => $sub->is_late,
                'late_time'             => $sub->late_time,
                'submitted_time_status' => $sub->submitted_time_status, // "late" | "early" | null
                'submitted_time_diff'   => $sub->submitted_time_diff,
                'submitted_time_label'  => $sub->submitted_time_label,  // "2 hours and 21 minutes late"
            ];
        })->values();

        // ---------- Assessment status (submitted / score / passed) ----------
        $schedule      = $employee->event?->schedule?->first();
        $assessments   = $schedule?->assessments ?? collect();
        $assessmentIds = $assessments->map(fn ($a) => $a->assessmentId ?? $a->id)->values();

        $scores = AssessmentAnswer::query()
            ->join('assessment_questions as q', 'q.id', '=', 'assessment_answers.assessment_question_id')
            ->where('assessment_answers.nominated_employee_id', $employee->id)
            ->whereIn('q.assessment_id', $assessmentIds)
            ->groupBy('q.assessment_id')
            ->selectRaw('q.assessment_id, SUM(assessment_answers.earned_points) as score')
            ->pluck('score', 'assessment_id');

        $totals = DB::table('assessment_questions')
            ->whereIn('assessment_id', $assessmentIds)
            ->groupBy('assessment_id')
            ->selectRaw('assessment_id, SUM(points) as total')
            ->pluck('total', 'assessment_id');

        foreach ($assessments as $a) {
            $id    = $a->assessmentId ?? $a->id;
            $score = (int) ($scores[$id] ?? 0);

            $a->setAttribute('submitted', $scores->has($id));
            $a->setAttribute('score', $score);
            $a->setAttribute('total_points', (int) ($totals[$id] ?? 0));
            $a->setAttribute('passed', $scores->has($id) && $score >= (int) $a->passing_score);
        }

        return $this->successMessage($employee, 'Employee list of event', 200);
    }

    private const FORM_MODELS = [
        'Learning Application Plan' => [
            'model' => LearningApplicationPlanForm::class,
            'with'  => [
                'foundations',
                'technical',
                'managerials',
                'supervisorys',
                'learningStrategies',
                'performanceIndicator',
                'beneficiaries',
                'resources',
                'targetCompletion',
            ],
        ],
        'Learning Application Monitoring Report' => [
            'model' => LearningApplicationMonitoringForm::class,
            'with'  => ['coreMonitoring', 'leaderShipMonitoring', 'technicalMonitoring'],
        ],

        'Learning Implementation Report' => [
            'model' => LearningImplementationForm::class,
            'with'  => ['coreImplementation', 'technicalImplementation', 'learderShipImplementation'],
        ],
    ];

    public function getForm(int $eventId, int $eventScheduleId, string $controlNo, string $formName)
    {
        $config = self::FORM_MODELS[$formName] ?? null;

        if (!$config) {
            return response()->json(['message' => "Unknown form: {$formName}"], 422);
        }

        $submission = EmployeeFormSubmission::where('event_id', $eventId)
            ->where('event_schedule_id', $eventScheduleId)
            ->where('control_no', $controlNo)
            ->where('form_name', $formName)
            ->first();

        if (!$submission) {
            return response()->json(['message' => 'No submission found'], 404);
        }

        Log::info('getForm debug', [
            'submission_id'   => $submission->id,
            'submission_key'  => $submission->getKey(),
            'key_name'        => $submission->getKeyName(),
            'submission_attrs' => $submission->getAttributes(),
            'model'           => $config['model'],
            'model_table'     => (new $config['model'])->getTable(),
            'model_connection' => (new $config['model'])->getConnectionName(),
            'total_rows'      => $config['model']::count(),
            'matching_rows'   => $config['model']::where('employee_form_submission_id', $submission->id)->count(),
            'sql'             => $config['model']::where('employee_form_submission_id', $submission->id)->toSql(),
        ]);

        $form = $config['model']::with($config['with'])
            ->where('employee_form_submission_id', $submission->id)
            ->first();

        if (!$form) {
            return response()->json(['message' => 'Submission exists but form details are missing'], 404);
        }

        return $this->successMessage(['submission ' => $submission, 'form' => $form], 'Employee list of event', 200);
    }


    public function competencyEvent(int $eventId, int $eventScheduleId, string $controlNo)
    {
        $employee_nominated = NominatedEmployee::select('id', 'office', 'full_name')
            ->where('event_id', $eventId)
            ->where('event_schedule_id', $eventScheduleId)
            ->where('control_no', $controlNo)
            ->first();

        $event = Event::where('id', $eventId)
            ->with(['schedule' => function ($query) use ($eventScheduleId) {
                $query->select('id', 'event_id', 'venue_name', 'conducted_by')
                    ->where('id', $eventScheduleId)
                    ->with(['eventCore', 'eventLeaderShip', 'eventTechnical', 'scheduleDateTime' => function($query){
                        $query->with('speakers');
                    }]);
            }])
            ->first();

            $event?->schedule->each(function ($schedule) {
            $schedule->schedule_date_range = $this->formatDateRanges($schedule->scheduleDateTime);

            // kunin ang speakers bago i-unset ang scheduleDateTime
            $speakers = $schedule->scheduleDateTime
                ->flatMap(fn ($dateTime) => $dateTime->speakers)
                ->unique('id')   // iisang speaker lang kahit ilang araw siya
                ->values();

            $schedule->setRelation('speakers', $speakers);
            $schedule->unsetRelation('scheduleDateTime');
        });
        return $this->successMessage(
            ['employee' => $employee_nominated, 'event' => $event],
            'Success fetch',
            200
        );
    }

    public function viewLearnerProgress(int $employeeFormSubmissionId)
    {
        $learnerProgressForm = LearnerProgressForm::with(['coreProgress', 'leaderShipProgress', 'technicalProgress'])
            ->where('employee_form_submission_id', $employeeFormSubmissionId)->first();

        if (!$learnerProgressForm) {
            return $this->errorMessage('Learner progress report form  not found', 400);
        }

        // $status = EmployeeFormSubmission::find($learnerProgressForm->employee_form_submission_id);

        return $this->successMessage([
            'form' => $learnerProgressForm,
            // 'status' => $status,
        ], 'Success fetch', 200);
    }

    public function viewLearnerApplicationMonitoring(int $employeeFormSubmissionId)
    {

        $learnera_application_monitoring = LearningApplicationMonitoringForm::with(['coreMonitoring', 'leaderShipMonitoring', 'technicalMonitoring'])
            ->where('employee_form_submission_id', $employeeFormSubmissionId)->first();

        if (!$learnera_application_monitoring) {
            return $this->errorMessage('Learning application monitoring report id not found', 400);
        }

        //  $status = EmployeeFormSubmission::find($learnera_application_monitoring->employee_form_submission_id);

        return $this->successMessage([
            'form' => $learnera_application_monitoring,
            // 'status' => $status,
        ], 'Success fetch', 200);
    }

    public function viewLearningApplicationPlan(int $employeeFormSubmissionId)
    {
        $learning_application_plan = LearningApplicationPlanForm::with([
            'foundation',
            'technical',
            'managerial',
            'supervisory',
            'learningStrategies',
            'performanceIndicator',
            'beneficiaries',
            'resources',
            'targetCompletion',
        ])->where('employee_form_submission_id', $employeeFormSubmissionId)->first();

        if (!$learning_application_plan) {
            return $this->errorMessage('Learning application plan id not found', 400);
        }

        //  $status = EmployeeFormSubmission::find($learning_application_plan->employee_form_submission_id);


        return $this->successMessage([
            'form' => $learning_application_plan,
            // 'status' => $status,
        ], 'Success fetch', 200);
    }

    public function viewLearningImplementation(int $employeeFormSubmissionId)
    {
        $learning_implementation = LearningImplementationForm::with([
            'coreImplementation',
            'learderShipImplementation',
            'technicalImplementation'
        ])->where('employee_form_submission_id', $employeeFormSubmissionId)->first();

        if (!$learning_implementation) {
            return $this->errorMessage('Learning implementation id not found', 400);
        }

        // $status = EmployeeFormSubmission::find($learning_implementation->employee_form_submission_id);


        return $this->successMessage([
            'form' => $learning_implementation,
            // 'status' => $status,
        ], 'Success fetch', 200);
    }

    public function viewResourcesSpeakerEvaluation(int $employeeFormSubmissionId)
    {

        $data = TrainingEvaluationSpeakers::with('speakerEvaluation')->where('employee_form_submission_id', $employeeFormSubmissionId)->first();
        return $this->successMessage($data, 'Submitted successfully', 200);
    }


    public function viewEvaluationInstrument(int $employeeFormSubmissionId)
    {

        $data = EvaluationInstrument::with(['facilitator', 'topic', 'feedback', 'venue_evaluation'])->where('employee_form_submission_id', $employeeFormSubmissionId)->first();
        return $this->successMessage($data, 'Submitted successfully', 200);
    }
}
