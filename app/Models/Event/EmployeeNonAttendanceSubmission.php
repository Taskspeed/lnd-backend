<?php

namespace App\Models\Event;

use Illuminate\Database\Eloquent\Model;

class EmployeeNonAttendanceSubmission extends Model
{
    //

    protected $table = 'employee_non_attendance_submissions';

    protected $fillable = [
        'nominated_employee_id',
        'schedule_date_time_id',
        'image',
        'is_submitted'

    ];
    
    protected $appends = ['employeeNonAttendanceId'];
    protected $hidden = ['id', 'created_at', 'updated_at'];

    public function getemployeeNonAttendanceIdAttribute()
    {
        return $this->id;
    }

    protected $casts = [
        'nominated_employee_id' => 'integer',
        'schedule_date_time_id' => 'integer',
        'is_submitted'
    ];
}
