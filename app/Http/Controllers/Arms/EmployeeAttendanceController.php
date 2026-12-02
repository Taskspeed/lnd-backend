<?php

namespace App\Http\Controllers\Arms;

use App\Http\Controllers\Controller;
use App\Models\Employee\NominatedEmployee;
use App\Services\Attendance\AttendanceSummaryService;
use App\Traits\ApiResponseTrait;


class EmployeeAttendanceController extends Controller
{
    use ApiResponseTrait;

    protected  AttendanceSummaryService $attendanceService;

    public function __construct(AttendanceSummaryService $attendanceService)
    {
        $this->attendanceService  = $attendanceService;
    }

    public function show(int $nominatedEmployeeId)
    {
        $employee = NominatedEmployee::findOrFail($nominatedEmployeeId);

       $summary = $this->attendanceService->summary($employee);

        return response()->json([
            'success' => true,
            'message' => 'success',
            'data' => [
                'non_attendee'       => $this->attendanceService->isNonAttendee($summary),
                'attendance_summary' => $summary,
            ],
        ]);
    }
}