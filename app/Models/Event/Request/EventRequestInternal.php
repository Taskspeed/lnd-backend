<?php

namespace App\Models\Event\Request;

use Illuminate\Database\Eloquent\Model;

class EventRequestInternal extends Model
{
    //

        protected $table = 'event_request_internal';


    protected $fillable = [
        'event_request_id',
    'activity_design',
        'memo',
        'program_copy',
        'speaker_profile',
        'presentation',
        'pre_test_assessment',
        'post_test_assessment',
        'nominated_participants',
        'actual_attendance',
        'documentation',

        'post_activity_report',
    ];
}
