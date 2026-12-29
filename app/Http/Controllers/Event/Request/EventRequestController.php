<?php

namespace App\Http\Controllers\Event\Request;

use App\Http\Controllers\Controller;
use App\Http\Requests\Event\EventAddRequest;

use App\Http\Requests\Event\EventCreateRequest;
use App\Http\Requests\Event\EventNominatedAddRequest;
use App\Http\Requests\Office\NominatedEmployeeRequest;
use App\Models\Event\Request\EventNominatedRequest;
use App\Models\Event\Request\EventRequest;
use App\Services\Event\Request\EventRequestService;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;


class EventRequestController extends Controller
{
    //

    use ApiResponseTrait;

    protected EventRequestService $eventRequestService;

    public function __construct(EventRequestService $eventRequestService)
    {
        $this->eventRequestService = $eventRequestService;
    }

    public function storeRequest(EventAddRequest $request)
    {
        $user = Auth::user();

        $validated = $request->validated();

        try {
            $data = $this->eventRequestService->eventRequest($validated, $user->sub_office);

            return $this->successMessage($data, 'Event Request successfully sent', 202);
        } catch (\Throwable $e) {
            $status = in_array($e->getCode(), [400, 404, 409, 422], true) ? $e->getCode() : 500;

            return $this->errorMessage($e->getMessage(), $status);
        }
    }

    public function deleteRequest(int $eventRequestedId)
    {
        $user = Auth::user();

        try {
            $this->eventRequestService->deleteEventRequest($eventRequestedId, $user->sub_office);

            return $this->successMessage(null, 'Event request deleted successfully', 200);
        } catch (\Throwable $e) {
            $status = in_array($e->getCode(), [400, 403, 404, 409, 422], true) ? $e->getCode() : 500;

            return $this->errorMessage($e->getMessage(), $status);
        }
    }


    public function indexRequest()
    {

        $user = Auth::user();

        $data = $this->eventRequestService->eventListRequest($user->sub_office);

        return $this->successMessage($data, 'Event request list', 202);
    }

    public function getEventRequest()
    {

        $data = $this->eventRequestService->getEventListRequest();

        return $this->successMessage($data, 'Event request list', 202);
    }

    public function getShowEvent(int $eventRequestedId)
    {
        $requestedEvent = EventRequest::with(['eventScheduleRequest','eventNominatedRequest'])
            ->findOrFail($eventRequestedId);

        $relation = strtolower($requestedEvent->training_source) === 'external'
            ? 'eventExternalRequest'
            : 'eventInternalRequest';

        $requestedEvent->load($relation);

        return $this->successMessage($requestedEvent, 'Event request details', 200);
    }

    public function viewDocument(int $eventRequestedId, string $field)
    {
        $requestedEvent = EventRequest::findOrFail($eventRequestedId);

        $isExternal = strtolower($requestedEvent->training_source) === 'external';

        $allowedFields = $isExternal
            ? [
                'invitation',
                'program_copy',
                'speaker_profile',
                'nomination_form',
                'acknowledgement_receipt',
                'nomination_slip',
                'travel_order',
                'attendance',
                'documentation',
                'certificate_of_attendance',
            ]
            : [
                'activity_design',
                'memo',
                'program_copy',
                'speaker_profile',
                'presentation',
                'pre_test_assessment',
                'post_test_assessment',
                'nominated_participants',
                'actual_attendance',
                'documentation',
                'post_activity_report',
            ];

        abort_unless(in_array($field, $allowedFields, true), 404, 'Invalid document field.');

        $details = $isExternal
            ? $requestedEvent->eventExternalRequest
            : $requestedEvent->eventInternalRequest;

        $path = $details?->{$field};

        abort_unless($path && Storage::disk('local')->exists($path), 404, 'Document not found.');

        return Storage::disk('local')->response($path);
    }

    public function approve(EventCreateRequest $request, int $eventRequestedId)
    {
        $validated = $request->validated();

        try {
            $result = $this->eventRequestService->create($validated, $eventRequestedId);

            return $this->successMessage($result, 'Approval successfully', 200,);
        } catch (\Throwable $e) {
            $status = in_array($e->getCode(), [400, 404, 409, 422], true) ? $e->getCode() : 500;

            return $this->errorMessage($e->getMessage(), $status);
        }
    }

    public function disapprove(Request $request, int $eventRequestedId)
    {
        $validated = $request->validate([
            'remarks' => 'required',
        ]);

        try {
            $event_request = EventRequest::find($eventRequestedId);

            $event_request->update([
                'status' => 'Disapproved',
                'remarks' => $validated['remarks']
            ]);

            return $this->successMessage($event_request, 'disapprove successfully', 200);
        } catch (\Throwable $e) {
            $status = in_array($e->getCode(), [400, 404, 409, 422], true) ? $e->getCode() : 500;

            return $this->errorMessage($e->getMessage(), $status);
        }
    }

    public function storeEmployeeRequest(EventNominatedAddRequest $request)
    {
        $user = Auth::user();

        $validated = $request->validated();

        try {
            $nominated_employee = $this->eventRequestService->storeNominatedRequestEmployee($validated, $user);

            return $this->successMessage($nominated_employee, 'success nominate employee', 200);
        } catch (\Throwable $e) {
            $status = in_array($e->getCode(), [400, 404, 409, 422], true) ? $e->getCode() : 500;

            return $this->errorMessage($e->getMessage(), $status);
        }
    }

    // public function getEmployeeNominatedRequest(int $employeeNominatedRequestId){

    //     $employee = EventNominatedRequest::where('event_request_id',$employeeNominatedRequestId)->get();

    //     return 
    // }
}
