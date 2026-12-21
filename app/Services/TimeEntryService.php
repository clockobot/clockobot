<?php

namespace App\Services;

use App\Models\TimeEntry;
use App\Models\User;

class TimeEntryService
{
    /**
     * Get total hours for time entries within a date range.
     *
     * This method calculates the total hours by summing up the duration
     * of all completed time entries (whereNotNull('end')) within the
     * specified date range, among those the viewer is allowed to see.
     */
    public function getTotalHours($startDate, $endDate, User $viewer): float
    {
        return TimeEntry::visibleTo($viewer)->whereBetween('start', [$startDate, $endDate])
            ->whereNotNull('end')
            ->get()
            ->sum(fn ($timeEntry) => $timeEntry->start->diffInMinutes($timeEntry->end)) / 60;
    }
}
