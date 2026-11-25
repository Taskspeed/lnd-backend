<?php

namespace App\Models\ARMS;

use Illuminate\Database\Eloquent\Model;

class Tblevent extends Model
{
    protected $connection = 'ARMS_DB';
    protected $table = 'tblevents';
    protected $primaryKey = 'ID';
    public $timestamps = false;

    protected $fillable = [
        'Event_name',
        'Event_date',
        'Event_from',
        'Event_to',
        'Event_venue',
        'userid',
        'date_created',
        'event_schedule_id',
        'is_lnd_event',
    ];

    protected $casts = [
        'event_schedule_id' => 'integer',
        'is_lnd_event'      => 'boolean',
    ];

    // Para gumana ang $event->id kahit "ID" ang column
    public function getIdAttribute()
    {
        return $this->attributes['ID'] ?? null;
    }
}