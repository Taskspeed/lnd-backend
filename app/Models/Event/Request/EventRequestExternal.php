<?php

namespace App\Models\Event\Request;

use Illuminate\Database\Eloquent\Model;

class EventRequestExternal extends Model
{
    //

    protected $table = 'event_request_external';


    protected $fillable = [
        'event_request_id',
        'invitation',
        'program_copy',
        'speaker_profile',
        'nomination_form',
        'acknowledgement_receipt',
        'nomination_slip',
        'travel_order',
        'attendance',
        'documentation',
        'certificate_of_attendance',
    ];

    protected $hidden = [
        'updated_at',
        'created_at'
    ];
}
