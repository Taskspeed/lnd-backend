<?php

namespace App\Http\Controllers\Office;

use App\Http\Controllers\Controller;
use App\Models\Event\Event;
use App\Models\Event\EventSchedule;
use App\Traits\FormatsDateRanges;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PostActivityReportController extends Controller
{
    //
    use FormatsDateRanges;


   public function generatePostActivityReport(int $scheduleId)
    {
        $userAuth = Auth::user();
        $data     = $this->dataPostActivityReport($scheduleId, $userAuth);

        $pdf = Pdf::loadView('forms.post-activity-report', $data)
            ->setPaper('a4', 'portrait');

        return $pdf->stream('post-activity-report.pdf');
    }

    private function dataPostActivityReport(int $scheduleId, Authenticatable $userAuth): array
    {
        $schedule = EventSchedule::with([
            'scheduleDateTime','event'
        ])->findOrFail($scheduleId);

        $event = $schedule->event;

        return [
     
            'officeName'        => $userAuth->sub_office,

            'title_of_activity' => $event->title_name,
          'date_of_activity' => $this->formatDateRanges($schedule->scheduleDateTime) ?? '',
            'venue'             => $schedule->venue_name ?? '',

     
        ];
    }
}
