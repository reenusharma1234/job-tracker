<?php

namespace App\Http\Controllers;

use App\Models\JobApplication;
use Illuminate\Http\Request;

class JobApplicationController extends Controller
{
       public function index(Request $request)
    {
        $query = JobApplication::where('user_id', $request->user()->id);

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('company_name', 'like', '%' . $request->search . '%')
                    ->orWhere('job_title', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $applications = $query->latest()->get();

        return view('applications.index', compact('applications'));
    }

    public function create()
    {
        return view('applications.form', ['application' => new JobApplication()]);
    }

    public function store(Request $request)
    {
        $data = $this->validateData($request);
        $data['user_id'] = $request->user()->id;
        JobApplication::create($data);

        return redirect()->route('applications.index');
    }

    public function edit(Request $request, JobApplication $application)
    {
        abort_unless($application->user_id == $request->user()->id, 403);

        return view('applications.form', compact('application'));
    }

    public function update(Request $request, JobApplication $application)
    {
        abort_unless($application->user_id == $request->user()->id, 403);
        $application->update($this->validateData($request));

        return redirect()->route('applications.index');
    }

    public function destroy(Request $request, JobApplication $application)
    {
        abort_unless($application->user_id == $request->user()->id, 403);
        $application->delete();

        return redirect()->route('applications.index');
    }

    private function validateData(Request $request)
    {
        return $request->validate([
            'company_name' => 'required|string|max:255',
            'job_title' => 'required|string|max:255',
            'location' => 'nullable|string|max:255',
            'job_link' => 'nullable|url|max:255',
            'status' => 'required|in:applied,interview,offer,rejected',
            'applied_date' => 'required|date',
            'interview_date' => 'nullable|date',
            'notes' => 'nullable|string',
        ]);
    }
}