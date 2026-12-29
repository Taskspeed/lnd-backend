<?php

namespace App\Models\Event\Request;

use Illuminate\Database\Eloquent\Model;

class EventRequest extends Model
{
    //

    protected $table = 'event_requests';


    protected $fillable = [
        'office_name',
        'training_source',
        'title',
        'venue',
        'status',
        'fee',
        'mode',
        'training_classification',
        'activity',
        'remarks',
        'conducted_by',
        'source'
    ];
      protected $hidden = [
        'updated_at',
  
    ];
    protected $casts = [
        'created_at' => 'date:F j, Y'
    ];

    public function eventInternalRequest()
    {
        return $this->hasOne(EventRequestInternal::class);
    }

    public function eventExternalRequest()
    {
        return $this->hasOne(EventRequestExternal::class);
    }
    public function eventScheduleRequest()
    {
        return $this->hasMany(EventRequestSchedule::class);
    }

    public function eventNominatedRequest()
    {
        return $this->hasMany(EventNominatedRequest::class, 'event_request_id');
    }
}
