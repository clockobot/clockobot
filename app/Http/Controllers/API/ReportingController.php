<?php

namespace App\Http\Controllers\API;

use App\Exports\ReportExport;
use App\Http\Controllers\Controller;
use App\Models\TimeEntry;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class ReportingController extends Controller
{
    /**
     * Reporting API: List time entries for the past week.
     */
    public function list(): JsonResponse
    {
        $startOfWeek = Carbon::now()->subWeek()->startOfDay();
        $endOfToday = Carbon::now()->endOfDay();

        $time_entries = TimeEntry::visibleTo(Auth::user())->whereNotNull('client_id')
            ->whereBetween('start', [$startOfWeek, $endOfToday])
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json(['success' => $time_entries], $this->httpStatusOk);
    }

    /**
     * Get filtered results based on provided criteria.
     */
    public function get_filtered_results(Request $request): JsonResponse
    {
        $validator = $this->validateFilters($request);

        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()], 422); // 422 Unprocessable Entity
        }

        $query = TimeEntry::visibleTo(Auth::user());

        if ($request->filled('client_id')) {
            $query->where('client_id', $request->client_id);
        }

        if ($request->filled('project_id')) {
            $query->where('project_id', $request->project_id);
        }

        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        if ($request->filled(['start_date', 'start_time'])) {
            $compiled_start_date = Carbon::createFromFormat('Y-m-d H:i', $request->start_date.' '.$request->start_time)->format('Y-m-d H:i:s');
            $query->where('start', '>=', $compiled_start_date);
        }

        if ($request->filled(['end_date', 'end_time'])) {
            $compiled_end_date = Carbon::createFromFormat('Y-m-d H:i', $request->end_date.' '.$request->end_time)->format('Y-m-d H:i:s');
            $query->where('end', '<=', $compiled_end_date);
        }

        $time_entries = $query->orderBy('start', 'desc')->get()->each(function ($time_entry) {
            $time_entry->hourly_duration = $time_entry->calculateDurationInHours();
        });

        return response()->json(['success' => $time_entries], $this->httpStatusOk);
    }

    /**
     * Generate and export the report.
     *
     * @return JsonResponse|void
     */
    public function get_export(Request $request): JsonResponse
    {
        if ($request->has('data')) {
            // Only the ids are trusted, the rest is read again among the entries this user can see.
            $entries = TimeEntry::finished()
                ->visibleTo(Auth::user())
                ->with(['client', 'project', 'user'])
                ->whereIn('id', collect(json_decode($request->data))->pluck('id')->filter(fn ($id) => is_numeric($id)))
                ->latest('start')
                ->get();
            $export = new ReportExport($entries);

            $fileName = 'report-'.now()->format('Y-m-d_H-i-s').'-'.Str::random(16).'.xlsx';
            $filePath = 'exports/'.$fileName;
            $export->store($filePath, 'local');

            $url = URL::temporarySignedRoute('exports.download', now()->addMinutes(30), ['filename' => $fileName]);

            return response()->json(['success' => $url], $this->httpStatusOk);
        }
    }

    /**
     * Validate the filter inputs.
     */
    private function validateFilters(Request $request): \Illuminate\Validation\Validator
    {
        return Validator::make($request->all(), [
            'client_id' => 'nullable|integer',
            'project_id' => 'nullable|integer',
            'user_id' => 'nullable|integer',
            'start_date' => 'nullable|date',
            'start_time' => 'nullable|date_format:H:i',
            'end_date' => 'nullable|date',
            'end_time' => 'nullable|date_format:H:i',
        ]);
    }
}
