<?php

namespace App\Models\Event\Request;

use App\Casts\TimeFormatCast;
use Illuminate\Database\Eloquent\Model;

class EventRequestSchedule extends Model
{
    //

    protected $table = 'event_request_date_time';


    protected $fillable = [
        'event_request_id',
        'schedule_date',
        'time_in',
        'time_out',

    ];

    protected $hidden = [
        'created_at',
        'updated_at'
    ];

    protected $casts = [
        'schedule_date' => 'date:F d, Y',
        'time_in' => TimeFormatCast::class,
        'time_out'  => TimeFormatCast::class,
    ];
}
