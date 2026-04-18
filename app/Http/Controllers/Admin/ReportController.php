<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Report;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Inertia\Response;

class ReportController extends Controller
{
    public function index(Request $request): Response
    {
        $status = $request->get('status', 'open');
        $reason = $request->get('reason', '');

        $query = Report::with(['reportable', 'resolver']);

        if (in_array($status, ['open', 'resolved', 'dismissed'])) {
            $query->where('status', $status);
        }

        if ($reason) {
            $query->where('reason', $reason);
        }

        // Get count of how many devices reported the same content (via reporter_uuid on the same reportable)
        $reports = $query->latest()->paginate(20)->withQueryString();

        // Get distinct reasons for the dropdown
        $reasons = Report::distinct()->pluck('reason')->filter()->values();

        return Inertia::render('Admin/Reports', [
            'reports' => $reports,
            'filters' => [
                'status' => $status,
                'reason' => $reason,
            ],
            'reasons' => $reasons,
            'counts' => [
                'open' => Report::open()->count(),
                'resolved' => Report::resolved()->count(),
                'dismissed' => Report::dismissed()->count(),
            ],
        ]);
    }

    public function resolveAll()
    {
        $openReports = Report::open()->with('reportable')->get();

        foreach ($openReports as $report) {
            if ($report->reportable) {
                $report->reportable->delete();
            }
            $report->resolve(Auth::id() ?? 1);
        }

        return back()->with('success', 'All open reports resolved successfully.');
    }
    public function resolve(Report $report)
    {
        if ($report->status !== 'open') {
            return back()->with('error', 'Report is already resolved.');
        }

        $report->resolve(Auth::id());

        // Delete the reported content
        if ($report->reportable) {
            $report->reportable->delete();
        }

        return back()->with('success', 'Report resolved and content removed.');
    }

    public function dismiss(Report $report)
    {
        if ($report->status !== 'open') {
            return back()->with('error', 'Report is already resolved.');
        }

        $report->dismiss(Auth::id());

        return back()->with('success', 'Report dismissed.');
    }
}
