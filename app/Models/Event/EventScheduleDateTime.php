<?php

namespace App\Models\Event;

use App\Casts\TimeFormatCast;
use Illuminate\Database\Eloquent\Model;

class EventScheduleDateTime extends Model
{
    //

    protected $table = 'schedule_date_times';

    protected $fillable = [
        // 'time_in',
        // 'time_out',
        'time_in_from',
        'time_in_to',
        'time_out_from',
        'time_out_to',
        'event_schedule_id',
        'schedule_date',
    ];

    protected $hidden = [
        'created_at',
        'updated_at',
        'id'
    ];

    protected $casts = [
        // 'time_in'   => TimeFormatCast::class,
        // 'time_out'  => TimeFormatCast::class,
        'time_in_from'   => TimeFormatCast::class,
        'time_in_to'  => TimeFormatCast::class,
        'time_out_from'  => TimeFormatCast::class,
        'time_out_to'  => TimeFormatCast::class,
        'event_schedule_id' => 'integer',
        'schedule_date' =>  'date:F d, Y'
    ];

    protected $appends = ['schedule_date_time_id'];

    public function getScheduleDateTimeIdAttribute()
    {
        return $this->id;
    }

    public function eventSchedule()
    {
        return $this->belongsTo(EventSchedule::class);
    }

    public function speakers()
    {
        return $this->hasMany(EventSpeaker::class, 'schedule_date_time_id');
    }
        public function nonAttendanceSubmission()
        {
            return $this->hasOne(EmployeeNonAttendanceSubmission::class, 'schedule_date_time_id');
        }
}
