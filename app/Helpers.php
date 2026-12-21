<?php

use App\Exports\ReportExport;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

if (! function_exists('process_hours_total')) {
    function process_hours_total($entries): string
    {
        $totalMinutes = 0;

        foreach ($entries as $time_entry) {
            [$hours, $minutes] = explode(':', $time_entry->calculateDurationInHours());
            $totalMinutes += $hours * 60 + $minutes;
        }

        $hours = floor($totalMinutes / 60);
        $minutes = $totalMinutes % 60;

        return $hours.':'.str_pad($minutes, 2, '0', STR_PAD_LEFT);
    }
}

if (! function_exists('export_time_entries')) {
    function export_time_entries($entries): BinaryFileResponse
    {
        return Excel::download(new ReportExport($entries), 'report.xlsx');
    }
}

if (! function_exists('format_minutes')) {
    /**
     * 74 minutes read as "1 h 14", the way the whole interface shows time.
     */
    function format_minutes(int|float $minutes): string
    {
        $minutes = (int) floor($minutes);

        return intdiv($minutes, 60).' h '.str_pad((string) ($minutes % 60), 2, '0', STR_PAD_LEFT);
    }
}
