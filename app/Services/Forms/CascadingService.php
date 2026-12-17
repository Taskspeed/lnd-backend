<?php

namespace App\Services\Forms;

use App\Models\Employee\NominatedEmployee;
use App\Traits\FormatsDateRanges;

class CascadingService


{
    use FormatsDateRanges;


    public function generateCascading(int $nominationEmployeeId): array
    {
        $nominated = NominatedEmployee::with([
            'eventSchedule.event',
            'eventSchedule.scheduleDateTime',
        ])->findOrFail($nominationEmployeeId);

        $schedule = $nominated->eventSchedule;

        return [
            // I. General Information
            'cascader'       => $nominated->full_name,
            'position'       => $nominated->designation,
            'office'         => $nominated->office,
            'training'       => $schedule->event->title_name,   // title from Event model
            'provider'       => $schedule->conducted_by,
            'dateConducted'  => $this->formatDateRanges($schedule->scheduleDateTime),
            'venue'          => $schedule->venue_name,

            // II. Session details (usually filled in by the cascader)
            'sessionDate'    => null,
            'sessionVenue'   => null,
            'duration'       => null,
            'modeOfDelivery' => null,   // 'Face-to-Face' | 'Online' | 'Hybrid'
            'competencies'   => null,

            // III - V
            'description'    => null,
            'photos'         => [],
            'notedBy'        => null,
            'notedByPosition'=> null,
        ];
    }
}
