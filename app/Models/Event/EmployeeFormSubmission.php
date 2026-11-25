<?php

namespace App\Models\Event;

use App\Models\Forms\LAMR\LearningApplicationMonitoringForm;
use App\Models\Forms\LAP\LearningApplicationPlanForm;
use App\Models\Forms\LES\EvaluationInstrument;
use App\Models\Forms\LIR\LearningImplementationForm;
use App\Models\Forms\LPR\LearnerProgressForm;
use App\Models\Forms\RSE\TrainingEvaluationSpeakers;
use Illuminate\Database\Eloquent\Model;

class EmployeeFormSubmission extends Model
{
    protected $table = 'employee_form_submissions';

    protected $fillable = [
        'event_id',
        'form_name',
        'control_no',
        'status',
        'submitted_at',
        'remarks',
        'event_schedule_id',
    ];

    protected $hidden = ['id', 'created_at', 'updated_at'];

    protected $appends = [
        'employee_form_submission_id',
        'is_late',
        'late_time',
        'submitted_time_status',
        'submitted_time_diff',
        'submitted_time_label',
        
    ];

    protected $casts = [
        'event_id'          => 'integer',
        'submitted_at'      => 'datetime:M j, Y \a\t g:i A',
        'event_schedule_id' => 'integer',
    ];

    public function getEmployeeFormSubmissionIdAttribute()
    {
        return $this->id;
    }

    public function eventSchedule()
    {
        return $this->belongsTo(EventSchedule::class);
    }

    // Isang beses lang kinukuwenta: status + interval
    private function submissionTiming(): ?array
    {
        $due = $this->eventSchedule?->form_due_date;

        if (!$this->submitted_at || !$due) {
            return null;
        }

        $late = $this->submitted_at->gt($due);

        return [
            'status'   => $late ? 'late' : 'early',
            'interval' => $late
                ? $due->diff($this->submitted_at)    // lampas sa due
                : $this->submitted_at->diff($due),   // bago ang due
        ];
    }

    // 7 hours, 10 minutes, and 1 second
    private function formatInterval(\DateInterval $d): string
    {
        $units = [
            'y' => 'year',
            'm' => 'month',
            'd' => 'day',
            'h' => 'hour',
            'i' => 'minute',
            's' => 'second',
        ];

        $parts = [];
        foreach ($units as $key => $label) {
            if ($d->$key > 0) {
                $parts[] = $d->$key . ' ' . $label . ($d->$key === 1 ? '' : 's');
            }
        }

        return match (count($parts)) {
            0       => '0 seconds',
            1       => $parts[0],
            2       => $parts[0] . ' and ' . $parts[1],
            default => implode(', ', array_slice($parts, 0, -1)) . ', and ' . end($parts),
        };
    }

    public function getSubmittedTimeStatusAttribute(): ?string
    {
        return $this->submissionTiming()['status'] ?? null;
    }

    public function getSubmittedTimeDiffAttribute(): ?string
    {
        $t = $this->submissionTiming();

        return $t ? $this->formatInterval($t['interval']) : null;
    }

    // "7 hours, 10 minutes, and 1 second late"
    public function getSubmittedTimeLabelAttribute(): ?string
    {
        $diff   = $this->submitted_time_diff;
        $status = $this->submitted_time_status;

        return $diff ? "{$diff} {$status}" : null;
    }

    // Naiwan para hindi masira ang kasalukuyang gumagamit
    public function getIsLateAttribute(): bool
    {
        return $this->submitted_time_status === 'late';
    }

    public function getLateTimeAttribute(): ?string
    {
        return $this->is_late ? $this->submitted_time_diff : null;
    }

    public function learningApplicationMonitoring(){
    return $this->hasMany(LearningApplicationMonitoringForm::class);
    }
     public function learningApplicationPlan(){
    return $this->hasMany(LearningApplicationPlanForm::class);
    }
     public function evaluationInstrument(){
    return $this->hasMany(EvaluationInstrument::class);
    }
     public function learningImplementation(){
    return $this->hasMany(LearningImplementationForm::class);
    }
     public function learnerProgress(){
    return $this->hasMany(LearnerProgressForm::class);
    }
     public function trainingEvaluationSpeaker(){
    return $this->hasMany(TrainingEvaluationSpeakers::class);
    }

// idagdag sa taas ng class
private const FORM_RELATIONS = [
    'Learning Application Plan'              => 'learningApplicationPlan',
    'Learning Implementation Report'         => 'learningImplementation',
    'Learning Application Monitoring Report' => 'learningApplicationMonitoring',
    'Learner Progress Report'                => 'learnerProgress',
    'Level 1 Evaluation Instrument'          => 'evaluationInstrument',
    'Resources Speaker Evaluation Form'      => 'trainingEvaluationSpeaker',
];

// kunin ang record ng form na tugma sa form_name
public function formRecord()
{
    $relation = self::FORM_RELATIONS[$this->form_name] ?? null;

    return $relation ? $this->getRelation($relation)->first() : null;
}
}