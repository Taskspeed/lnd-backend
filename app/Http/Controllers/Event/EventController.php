<?php

namespace App\Http\Controllers\Event;

use App\Http\Controllers\Controller;
use App\Http\Requests\Event\EventAddScheduleRequest;
use App\Http\Requests\Event\EventCreateRequest;
use App\Http\Requests\Event\EventEditRequest;
use App\Http\Requests\Event\EventUpdateScheduleRequest;
use App\Http\Requests\Pagination\ListEventRequest;
use App\Models\Event\Event;
use App\Models\Event\EventSchedule;
use App\Services\Event\EventService;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\Request;

class EventController extends Controller
{
    //
    use ApiResponseTrait;

    protected EventService $eventService;

    public function __construct(EventService $eventSerice)
    {
        $this->eventService = $eventSerice;
    }

    public function index(ListEventRequest $request)
    {
            $validated = $request->validated();

        try {
            $result = $this->eventService->listOfEvent($validated);

            return $this->successMessage($result, 'success fetch', 200,);
        } catch (\Throwable $e) {
            return $this->errorMessage($e->getMessage(), 500);
        }
    }

    public function view(Request $request, int $eventId)
    {

        try {
            $perPage = min(max($request->integer('per_page', 10), 1), 100);

            $result = $this->eventService->show($eventId,$perPage);

            return $this->successMessage($result, 'success fetch', 200,);
        } catch (\Exception $e) {
            return $this->errorMessage($e->getMessage(), 500);
        }
    }

    public function store(EventCreateRequest $request)
    {
        $validated = $request->validated();

        try {
            $result = $this->eventService->create($validated);

            return $this->successMessage($result, 'Schedule added successfully', 200,);
        } catch (\Throwable $e) {
            return $this->errorMessage($e->getMessage(), 500);
        }
    }



    public function destory(int $eventId)
    {

        try {
            $result = $this->eventService->delete($eventId);

            return $this->successMessage($result, 'success deleted', 200,);
        } catch (\Throwable $e) {
            return $this->errorMessage($e->getMessage(), 500);
        }
    }


    public function edit(EventEditRequest $request, int $eventId)
    {
        $validated = $request->validated();

        try {
            $result = $this->eventService->editEvent($validated, $eventId);

            return $this->successMessage($result, 'success update', 200,);
        } catch (\Exception $e) {
            return $this->errorMessage($e->getMessage(), 500);
        }
    }

    public function show(Request $request, int $eventId, int $eventScheduleId )
    {
        $perPage = $request->input('per_page', 10);
        $office  = $request->filled('office') ? trim($request->query('office')) : null; // optional
        $status  = $request->query('status');

        try {
        $result = $this->eventService->nominatedEmployee($eventId, $eventScheduleId, $perPage, $office, $status);

            return $this->successMessage($result, 'success fetch', 200);
        } catch (\Exception $e) {
            return $this->errorMessage($e->getMessage(), 500);
        }
    }



    public function eventDetails(int $eventId, int $eventScheduleId)
    {

        try {
            $result = $this->eventService->details($eventId, $eventScheduleId);

            return $this->successMessage($result, 'success fetch', 200,);
        } catch (\Exception $e) {
            return $this->errorMessage($e->getMessage(), 500);
        }
    }

    public function eventDetailsOffice(int $eventId)
    {

        try {
            $result = $this->eventService->event($eventId);

            return $this->successMessage($result, 'success fetch', 200,);
        } catch (\Exception $e) {
            return $this->errorMessage($e->getMessage(), 500);
        }
    }
}
