<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JobApplication;
use Illuminate\Http\Request;

class JobApplicationController extends Controller
{
    public function index(Request $request)
    {
        $query = JobApplication::with('vacancy')->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('position')) {
            $query->where('position', 'like', '%'.$request->position.'%');
        }

        $applications = $query->paginate(20);

        // Mark all as read when viewing the list
        JobApplication::where('is_read', false)->update(['is_read' => true]);

        return view('admin.careers.applications.index', compact('applications'));
    }

    public function show(JobApplication $application)
    {
        $application->update(['is_read' => true]);
        return view('admin.careers.applications.show', compact('application'));
    }

    public function updateStatus(Request $request, JobApplication $application)
    {
        $request->validate(['status' => 'required|in:new,reviewed,shortlisted,rejected,hired']);
        $application->update([
            'status' => $request->status,
            'notes'  => $request->notes ?? $application->notes,
        ]);
        return back()->with('success', 'Application status updated.');
    }

    public function destroy(JobApplication $application)
    {
        $application->delete();
        return back()->with('success', 'Application deleted.');
    }
}
