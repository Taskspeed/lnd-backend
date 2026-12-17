<?php

namespace App\Http\Controllers\HR;

use App\Http\Controllers\Controller;
use App\Http\Resources\Certification\EmployeeCertificateResource;
use App\Mail\CertificateMail;
use App\Models\Certificate\Template\CertificateTemplate;
use App\Models\Employee\Certificate;
use App\Models\Employee\NominatedEmployee;
use App\Models\Event\Event;
use App\Models\Event\EventSchedule;
use App\Models\RSP\vwEmployee;
use App\Models\RSP\xPersonalAddt;
use App\Models\RSP\xTraining;
use App\Notifications\CertificationReceivedNotification;
use App\Services\Attendance\AttendanceSummaryService;
use App\Services\Certificate\Template\CertificateTemplateRendererService;
use App\Services\HR\Certification\CertificateService;
use App\Traits\ApiResponseTrait;
use App\Traits\FormatsDateRanges;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Notifications\DatabaseNotification;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CertificateController extends Controller
{

    use ApiResponseTrait;
    use FormatsDateRanges;


    protected CertificateService $certificateService;
    protected  AttendanceSummaryService $attendanceService;

    public function __construct(CertificateService $certificateService, AttendanceSummaryService $attendanceService)
    {
        $this->certificateService = $certificateService;
        $this->attendanceService = $attendanceService;
    }
    private function makePdf(array $data, ?int $templateId)
    {
        // Walang pinili: gamitin ang dating default na view
        if (!$templateId) {
            return Pdf::loadView('certificates.certificate', $data)->setPaper('a4', 'landscape');
        }

        $template = CertificateTemplate::where('is_active', true)->findOrFail($templateId);

        return app(CertificateTemplateRendererService::class)->render($template, $data);
    }

    // walang epekto sa DB, walang email — panonood lang
    public function preview(Request $request, int $nominatedEmployeeId)
    {
        $request->validate(['template_id' => ['nullable', 'integer', 'exists:certificate_templates,id']]);

        $data = $this->buildCertificateData($nominatedEmployeeId);

        return $this->makePdf($data, $request->integer('template_id') ?: null)
            ->stream('certificate-preview.pdf');
    }

    // ito na ang talagang nag-eemail
    public function send(Request $request, int $nominatedEmployeeId)
    {
        $request->validate([
            'template_id' => ['required', 'integer', 'exists:certificate_templates,id'],
        ]);

        $nominee = NominatedEmployee::findOrFail($nominatedEmployeeId);

        // if ($nominee->certificate_issued) {
        //     return $this->errorMessage("A certificate has already been issued to {$nominee->full_name}.", 422);
        // }

        $nomineeEmail = xPersonalAddt::where('ControlNo', $nominee->control_no)->first();

        if (!$nomineeEmail || !$nomineeEmail->EmailAdd) {
            return $this->errorMessage('No email address found for this employee', 422);
        }

        $data = $this->buildCertificateData($nominatedEmployeeId);

        // Parehong makePdf ang gamit ng preview, kaya ang nakita sa preview ang ipapadala
        $pdfContent = $this->makePdf($data, $request->integer('template_id'))->output();

        // 1. I-save sa storage + certificate table
        $certificate = $this->storeCertificate(
            $pdfContent,
            $nominee->control_no,
            $data['trainingTitle'],
            $data['hours'],
            $data['conducted_by'],
            $data['type_name'],
        );

        $this->storeTraining(
            $nominee->control_no,
            $data['trainingTitle'],
            $data['hours'],
            $data['conducted_by'],
            $data['type_name'],
            $data['dateFrom'],
            $data['dateTo'],
            $data['dates'],
        );

        // 2. I-queue ang email gamit ang parehong PDF
        Mail::to($nomineeEmail->EmailAdd)
            ->queue(new CertificateMail(
                $pdfContent,
                $data['recipientName'],
                $data['trainingTitle'],
                $data['signatoryName'],
                $data['signatoryTitle'],
                $data['dateIssued'],
            ));

        $nominee->update([
            'created_at'         => now(),
            'certificate_issued' => true,
        ]);

        return $this->successMessage($certificate, 'Certificate queued for sending', 200);
    }


    // store certificate on certificate 
    private function storeCertificate(
        string $pdfContent,
        string $controlNo,
        string $title,
        int $hours,
        string $conducted_by,
        string $type_name,

    ): Certificate {
        $path = "certificates/{$controlNo}/" . Str::uuid() . '.pdf';
        Storage::disk('public')->put($path, $pdfContent);

        try {
            $certificate = Certificate::create([
                'control_no'       => $controlNo,
                'title'            => $title,
                'certificate_path' => $path,
                'hours'            => $hours,
                'conducted_by'     => $conducted_by,
                'activity'         => $type_name,
            ]);
        } catch (\Throwable $e) {
            // huwag mag-iwan ng orphan file kapag pumalya ang DB
            Storage::disk('public')->delete($path);
            throw $e;
        }

        $this->notifyCertificate($certificate, $controlNo, $title);

        return $certificate;
    }

    private function notifyCertificate(
        Certificate $certificate,
        string $controlNo,
        string $title,

    ): void {
        try {
            $notification = new CertificationReceivedNotification(
                certificateId: $certificate->id,
                controlNo: $controlNo,
                title: $title

            );

            DatabaseNotification::create([
                'id'              => (string) Str::uuid(),
                'type'            => CertificationReceivedNotification::class,
                'notifiable_type' => NominatedEmployee::class, // pareho sa submission notification
                'notifiable_id'   => $controlNo,
                'data'            => $notification->toArray(new \stdClass),
            ]);
        } catch (\Throwable $e) {
            Log::warning('Failed to send certificate notification', [
                'certificate_id' => $certificate->id,
                'error'          => $e->getMessage(),
            ]);
        }
    }

    private function buildCertificateData(int $nominatedEmployeeId): array
    {
        $nominee  = NominatedEmployee::findOrFail($nominatedEmployeeId);

        $event    = Event::find($nominee->event_id);
        $schedule = EventSchedule::with('scheduleDateTime')->find($nominee->event_schedule_id);

        // sync_to_arms = true  -> earned hours galing sa attendance (ARMS)
        // sync_to_arms = false -> walang attendance, gamitin ang hours ng schedule
        $earnedHours = $schedule?->sync_to_arms
            ? $this->attendanceService->totalHours($nominatedEmployeeId)
            : ($schedule?->hours ?? 0);

        return [
            'recipientName'  => $nominee->full_name,
            'trainingTitle'  => $event?->title_name ?? '',
            'earned_hours'   => $earnedHours,   // hal. 18
            'type_name'      => $schedule?->type_name ?? '',
            'dates'          => $schedule
                ? $this->formatDateRanges($schedule->scheduleDateTime)
                : null,   // hal. "October 1 - 2, 2026"
            'venue_name'     => $schedule?->venue_name ?? '',
            'mode_name'      => $schedule?->mode_name ?? '',
            'category_name'  => $schedule?->category_name ?? '',
            'conducted_by'   => $schedule?->conducted_by ?? '',
            'event_hours'    => $schedule?->hours ?? '',
        ];
    }


    private function storeTraining(
        string $controlNo,
        string $title,
        int $hours,
        string $conductedBy,
        string $typeName,
        ?string $dateFrom,
        ?string $dateTo,
        ?string $dates,
    ) {
        try {
            $training = xTraining::firstOrCreate(
                ['ControlNo' => $controlNo, 'Training' => $title, 'DateFrom' => $dateFrom],
                [
                    'NumHours'  => $hours,
                    'Conductor' => $conductedBy,
                    'DateTo'    => $dateTo,
                    'type'      => $typeName,
                    'Dates'     => $dates,
                ]
            );

            Log::info('storeTraining', [
                'created'  => $training->wasRecentlyCreated, // true = bagong insert, false = existing na
                'training' => $training->toArray(),
            ]);

            return $training;
        } catch (\Throwable $e) {
            Log::error('storeTraining failed: ' . $e->getMessage());
            throw $e;
        }
    }

    public function employeeCertificateRelease(Request $request)
    {
        $perPage = $request->input('per_page', 10);

        $data = $this->certificateService->certificateRelease($perPage, $request);

        return $this->successMessage($data, 'Employee have Certificate', 200);
    }

    public function employeeListOfCertificate(string $controlNo, Request $request)
    {
        $search  = $request->query('search');
        $perPage = (int) $request->query('per_page', 10);

        $certificate = $this->certificateService->certificate($controlNo, $search, $perPage);

        $certificate->getCollection()->transform(
            fn($item) => new EmployeeCertificateResource($item)
        );

        return $this->successMessage($certificate, 'Employee have Certificate', 200);
    }

    public function getEmployeeProfile(string $controlNo)
    {

        $employee = vwEmployee::select('ControlNo', 'name', 'position', 'status', 'sg', 'level')->where('ControlNo', $controlNo)->first();

        return $this->successMessage($employee, 'Employee Details', 200);
    }

    public function certificateTraining(Request $request, string $controlNo)
    {
        $perPage = max(1, min((int) $request->query('per_page', 5), 50));
        $page    = max(1, (int) $request->query('page', 1));

        $nominations = NominatedEmployee::select(
            'id',
            'control_no',
            'nominate_status',
            'certificate_issued',
            'event_id',
            'event_schedule_id'
        )
            ->where('certificate_issued', true)
            ->where('control_no', $controlNo)
            ->with([
                'event',
                'eventSchedule' => function ($query) {
                    $query->with('scheduleDateTime')->select('id', 'event_id', 'venue_name', 'type_name');
                },
            ])
            ->get();

        $items = $nominations->map(function ($nomination) {
            $schedule  = $nomination->eventSchedule;
            $event     = $nomination->event;
            $dateTimes = $schedule?->scheduleDateTime ?? collect();

            return [
                'schedule_id' => $schedule?->id,
                'event_id'    => $nomination->event_id,
                'title_name'  => $event?->title_name,   // PALITAN kung iba ang column
                'type_name'   => $schedule?->type_name,    // PALITAN kung iba ang column
                'venue_name'  => $schedule?->venue_name,
                'date_range'  => $this->formatDateRanges($dateTimes),
                'days'        => $dateTimes->count(),
            ];
        })
            ->sortByDesc('schedule_id')
            ->values();

        $stats = [
            'total_events' => $items->count(),
            'by_type'      => $items->groupBy('type_name')->map->count(),
        ];

        $events = new LengthAwarePaginator(
            $items->forPage($page, $perPage)->values(),
            $items->count(),
            $perPage,
            $page,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        return $this->successMessage(
            ['stats' => $stats, 'events' => $events],
            'Employee training details',
            200
        );
    }
}
