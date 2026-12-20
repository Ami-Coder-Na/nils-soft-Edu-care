<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Feedback;
use App\Models\Report;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function reports(Request $request): View
    {
        $status = $request->string('status', 'open')->toString();
        $reports = Report::with(['question:id,question_text', 'user:id,name'])
            ->when($status !== 'all', fn ($q) => $q->where('status', $status))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.reports.index', compact('reports', 'status'));
    }

    public function resolveReport(Request $request, Report $report): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:open,resolved,dismissed'],
            'admin_note' => ['nullable', 'string', 'max:1000'],
        ]);

        $report->update($validated);

        return back()->with('success', 'রিপোর্ট আপডেট করা হয়েছে।');
    }

    public function feedback(): View
    {
        $feedbacks = Feedback::with('user:id,name')->latest()->paginate(20);

        return view('admin.reports.feedback', compact('feedbacks'));
    }
}
