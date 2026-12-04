<?php

namespace App\Http\Controllers\Erms\Form;

use App\Http\Controllers\Controller;
use App\Models\Employee\NominatedEmployee;
use App\Models\Event\EmployeeNonAttendanceSubmission;
use App\Services\EmployeeFileServices;
use App\Traits\ApiResponseTrait;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EmployeeNonAttendanceController extends Controller
{
    //

    use ApiResponseTrait;

    protected EmployeeFileServices $employeeFileService;

    public function __construct(EmployeeFileServices $employeeFileService)
    {
        $this->employeeFileService = $employeeFileService;
    }

    public function generateNonAttendance(Request $request, int $nominationEmployeeId)
    {
        $employee = NominatedEmployee::select('id', 'event_schedule_id', 'event_id', 'full_name', 'designation')
            ->with(['eventSchedule' => function ($query) {
                $query->select('id', 'event_id')
                    ->with('event:id,title_name');
            }])
            ->findOrFail($nominationEmployeeId);

        $pdf = Pdf::loadView('forms.print.pdf.non-attendance', [
            'participant' => $employee->full_name,
            'position'    => $employee->designation,
            'event'       => $employee->eventSchedule?->event?->title_name,
            'date'        => '',   // wala pa, ilalagay natin mamaya
            'reason'      => '',   // wala pa, ilalagay natin mamaya
        ])->setPaper('a4');

        return $pdf->download('JUSTIFICATION FOR NON & INCOMPLETE ATTENDANCE FOR L&D TRAININGS.pdf');
    }


    public function uploadNonAttendance(Request $request, EmployeeFileServices $fileService)
    {
        $validated = $request->validate([
            'nominated_employee_id' => 'required|exists:nominated_employees,id',
            'schedule_date_time_id' => 'required|exists:schedule_date_times,id',
            'image'                 => 'required|image|mimes:jpg,jpeg,png|max:10240', // 10MB
        ]);

        $employee = NominatedEmployee::select('id', 'control_no', 'event_schedule_id')
            ->findOrFail($validated['nominated_employee_id']);

        $path = $fileService->upload(
            $employee->control_no,
            $employee->event_schedule_id,
            $request->file('image'),
            'forms'
        );

        try {
            $submission = EmployeeNonAttendanceSubmission::create([
                'nominated_employee_id' => $employee->id,
                'schedule_date_time_id' => $validated['schedule_date_time_id'],
                'image'                 => $path,
                'is_submitted'          => true,
            ]);
        } catch (\Throwable $e) {
            // kapag pumalya ang DB insert, huwag mag-iwan ng orphan file
            $fileService->delete($path);
            throw $e;
        }

        return $this->successMessage($submission, 'Non-attendance justification uploaded.', 201);
    }

       public function viewImageNonAttendance(int $employeeNonAttendanceId)
    {
        $form = EmployeeNonAttendanceSubmission::findOrFail($employeeNonAttendanceId);
        $path = $form->getRawOriginal('image');

        abort_unless($path && $this->employeeFileService->exists($path), 404, 'File not found.');

        return Storage::disk('local')->response($path);
    }
}
