<?php

namespace App\Http\Controllers;

use App\Models\Report;
use App\Models\Reply;
use App\Models\Thread;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ReportController extends Controller
{
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'reportable_type' => 'required|in:thread,reply',
            'reportable_id' => 'required|integer',
            'reason' => 'required|string|max:255',
            'details' => 'nullable|string|max:1000',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator);
        }

        $deviceUuid = $request->attributes->get('device_uuid');

        // Determine the actual model class
        $modelClass = $request->reportable_type === 'thread' 
            ? Thread::class 
            : Reply::class;

        // Check if the reportable exists
        $reportable = $modelClass::find($request->reportable_id);
        if (!$reportable) {
            return back()->with('error', 'Content not found.');
        }

        // Check for duplicate reports from same device
        $existingReport = Report::where('reportable_type', $modelClass)
            ->where('reportable_id', $request->reportable_id)
            ->where('reporter_uuid', $deviceUuid)
            ->where('status', 'open')
            ->first();

        if ($existingReport) {
            return back()->with('message', 'You have already reported this content.');
        }

        Report::create([
            'reportable_type' => $modelClass,
            'reportable_id' => $request->reportable_id,
            'reason' => $request->reason,
            'details' => $request->details,
            'reporter_uuid' => $deviceUuid,
            'status' => 'open',
        ]);

        return back()->with('success', 'Report submitted. Thank you for helping keep our community safe.');
    }
}
