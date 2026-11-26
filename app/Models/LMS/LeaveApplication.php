<?php

namespace App\Models\LMS;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class LeaveApplication extends Model
{
    //
    protected $connection = 'LMS_DB';
    protected $table = 'tblLeaveApplications';

    protected $appends = ['leaveApplicationId', 'selected_dates_formatted'];
    protected $hidden = ['id'];
    protected $casts = [
        'selected_dates' => 'array',
    ];



    protected function selectedDatesFormatted(): Attribute
    {
        return Attribute::make(
            get: fn() => collect($this->selected_dates ?? [])
                ->map(fn($date) => Carbon::parse($date)->format('F j, Y'))
                ->all(),
        );
    }
    public function getLeaveApplicationIdAttribute()
    {
        return $this->id;
    }
}
