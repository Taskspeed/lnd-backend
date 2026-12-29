<?php

namespace App\Models\Event;

use App\Casts\TimeFormatCast;
use App\Models\Employee\NominatedEmployee;
use App\Models\Event\Assessment\Assessment;
use App\Models\Event\Compentecy\EventCore;
use App\Models\Event\Compentecy\EventLeadership;
use App\Models\Event\Compentecy\EventTechnical;
use App\Models\Event\EventForm;
use Carbon\Carbon;
use DateTime;
use Illuminate\Database\Eloquent\Model;

class EventSchedule extends Model
{
    //

    protected $table = 'event_schedules';

    protected $fillable = [
        'event_id',
        'venue_name',
        'mode_name',
        'status',
        'hours',
        'qualifications',
        'fee',
        'type_name',
        'source_name',
        'category_name',
        'conducted_by',
        'learning_intervention',
        'sync_to_arms',
        'form_open_date',
        'form_due_date',
        'sg_from',
        'sg_to',
        'is_assessment_open',
        'training_classification'
    ];

    protected $casts = [
        'event_id' => 'integer',
        'hours'  => 'integer',
        'participants_count' => 'integer',
        'certificates_issued_count' => 'integer',
        'sync_to_arms' => 'boolean',
        'approved_count' => 'integer',
        'pending_count' => 'integer',
        'sg_to' => 'integer',
        'sg_from' => 'integer',
        //  'form_open_date' => 'immutable_datetime',
        'is_assessment_open' => 'boolean',
        'form_open_date' => 'datetime:M j, Y \a\t g:i A',
        'form_due_date' => 'datetime:M j, Y \a\t g:i A', // kahit may format, Carbon pa rin ang value

    ];

    protected $appends = ['scheduleId', 'computedStatus'];
    protected $hidden = ['id', 'created_at', 'updated_at', 'status'];

    public function getComputedStatusAttribute()
    {
        $dates = $this->scheduleDateTime()
            ->orderBy('schedule_date') // palitan kung ibang column name
            ->pluck('schedule_date');

        if ($dates->isEmpty()) {
            return $this->status; // fallback sa manual status kung wala pang date
        }

        $start = Carbon::parse($dates->first())->startOfDay();
        $end   = Carbon::parse($dates->last())->endOfDay();
        $today = Carbon::now();

        if ($today->lt($start)) {
            return 'up-coming';
        } elseif ($today->between($start, $end)) {
            return 'ongoing';
        } else {
            return 'complete';
        }
    }


    public function getScheduleIdAttribute()
    {
        return $this->id;
    }

    public function scheduleDateTime()
    {
        return $this->hasMany(EventScheduleDateTime::class);
    }

    public function office()
    {
        return  $this->hasMany(EventDepartment::class);
    }
    public function speaker()
    {
        return $this->hasManyThrough(
            EventSpeaker::class,
            EventScheduleDateTime::class,
            'event_schedule_id',      // Foreign key sa schedule_date_times
            'schedule_date_time_id',  // Foreign key sa event_speakers
            'id',                     // Local key sa event_schedules
            'id'                      // Local key sa schedule_date_times
        );
    }
    public function nominatedEmployee()
    {
        return $this->hasMany(NominatedEmployee::class);
    }

    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    // competency
    public function eventCore()
    {

        return $this->hasMany(EventCore::class);
    }

    public function eventTechnical()
    {

        return $this->hasMany(EventTechnical::class);
    }

    public function eventLeadership()
    {

        return $this->hasMany(EventLeadership::class);
    }

    public function employeeTag()
    {

        return $this->hasMany(EventEmployeeTag::class);
    }

    // public function eventAssessment()
    // {

    //     return $this->hasMany(EventAssessment::class);
    // }

    public function form()
    {
        return  $this->hasMany(EventForm::class);
    }

    public function assessments()
    {
        return $this->hasMany(Assessment::class);
    }


    public function employeeSubmission()
    {
        return $this->hasMany(EmployeeFormSubmission::class);
    }
}
