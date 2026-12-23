<?php

namespace App\Models\Event\Request;

use Illuminate\Database\Eloquent\Model;

class EventNominatedRequest extends Model
{
    //

    protected $table = 'event_nominated_request';

    protected $fillable = [
        'event_request_id',
        'control_no',
        'office',
        'full_name',
        'designation',
        'status',
        'sg',
        'level',
        'nominate_status',
        'nominate_reason',
        'nomination_remarks'

    ];
    public function eventRequest()
{
    return $this->belongsTo(EventRequest::class, 'event_request_id');
}
}
