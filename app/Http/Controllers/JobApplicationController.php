<?php

namespace App\Http\Controllers;

use App\Models\JobApplication;
use App\Models\JobPosting;
use App\Notifications\JobApplicationReceived;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;

class JobApplicationController extends Controller
{
    /**
     * Handle a job application submitted from the public Jobs page.
     */
    public function store(Request $request, JobPosting $jobPosting)
    {
        abort_unless($jobPosting->is_active && (! $jobPosting->closes_at || $jobPosting->closes_at->endOfDay()->isFuture()), 404);

        // Honeypot: real visitors never fill this hidden field.
        if (filled($request->input('website'))) {
            return redirect(route('jobs') . '#job-' . $jobPosting->id)
                ->with('jobs_application_success', $jobPosting->id);
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'cover_letter' => ['nullable', 'string', 'max:5000'],
            'cv' => ['required', 'file', 'mimes:pdf,doc,docx', 'max:5120'],
        ]);

        $cvPath = $request->file('cv')->store('job-applications', 'local');

        $application = JobApplication::create([
            'job_posting_id' => $jobPosting->id,
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'cover_letter' => $data['cover_letter'] ?? null,
            'cv_path' => $cvPath,
        ]);

        $recipient = $jobPosting->application_email ?: config('mail.from.address');

        if ($recipient) {
            try {
                Notification::route('mail', $recipient)
                    ->notify(new JobApplicationReceived($application));
            } catch (\Throwable $e) {
                // The application is already saved; a failed email must not break the submission.
                report($e);
            }
        }

        return redirect(route('jobs') . '#job-' . $jobPosting->id)
            ->with('jobs_application_success', $jobPosting->id);
    }
}
