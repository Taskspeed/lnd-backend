<?php

namespace App\Http\Controllers\Erms\Form;

use App\Http\Controllers\Controller;
use App\Services\Forms\CascadingService;
use App\Traits\ApiResponseTrait;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class EmployeeCascadingController extends Controller
{
    //
      use ApiResponseTrait;

    protected CascadingService $cascadingService;


    public function __construct(CascadingService $cascadingService)
    {
        $this->cascadingService = $cascadingService;

    }

    
    public function cascading(int $nominationEmployeeId)
    {

        $data = $this->cascadingService->generateCascading($nominationEmployeeId);

        $pdf = Pdf::loadView('forms.print.pdf.cascading-learning-session-report', $data)
            ->setPaper('a4', 'portrait');

        return $pdf->stream('cascading-learning-session-report.pdf');
    }
}
