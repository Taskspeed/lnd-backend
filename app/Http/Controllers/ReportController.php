<?php

namespace App\Http\Controllers;

use App\Models\Event\EventSchedule;
use App\Models\Report;
use App\Traits\ApiResponseTrait;
use App\Traits\FormatsDateRanges;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


class ReportController extends Controller
{
    use ApiResponseTrait;
    use FormatsDateRanges;

    public function store(Request $request)
    {

        $validateData = $request->validate([
            'report_name' => 'required|string',
        ]);

        return DB::transaction(function () use ($validateData) {
            $report = Report::create($validateData);

            if (!$report) {
                throw new \Exception('Failed to create  report');
            }

           return $this->successMessage($report, 'success created', 202);
        });
    }

    public function index()
    {
        $report = Report::all();

        return $this->successMessage($report, 'fetch report list', 200);
    }

    public function learning_development_screening_form(int $scheduleId){

        $schedule = EventSchedule::with(['event','EventScheduleDateTime','eventCore','eventTechnical','eventLeadership'])->find($scheduleId);


        $pdf = Pdf::loadView('forms.learning-development-screening-form', $schedule)
            ->setPaper('a4', 'portrait');

        return $pdf->stream('LEARNING AND DEVELOPMENT (L&D) COMPETENCY NEEDS SCREENING FORM.pdf');

       
    }


}
