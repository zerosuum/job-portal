<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\JobVacancy;
use App\Models\User;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ApplicationsExport;
use App\Mail\JobAppliedMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;
use App\Notifications\NewJobApplicationNotification;
use App\Notifications\ApplicationStatusUpdatedNotification;
use Illuminate\Support\Facades\Auth;
class ApplicationController extends Controller
{
    public function index(JobVacancy $job)
    {
        $applications = Application::with('user')
            ->where('job_id', $job->id)
            ->latest()
            ->get();

        return view('applications.index', compact('job', 'applications'));
    }

public function store(Request $request, JobVacancy $job)
{
    $request->validate([
        'cv' => 'required|file|mimes:pdf|max:2048',
    ]);

    $path = $request->file('cv')->store('cv', 'public');

    $application = Application::create([
        'user_id' => auth()->id(),
        'job_id'  => $job->id,
        'cv'      => $path,
        'status'  => 'Pending',
    ]);

    $user = $application->user;

$admin = User::where('role', 'admin')->first();

try {
    $mailable = new JobAppliedMail($application);

    $mailer = Mail::to($user->email);

    if ($admin && $admin->email) {
        $mailer->cc($admin->email);
    }

    $mailer->queue($mailable);
} catch (\Throwable $e) {
    \Log::warning('Gagal kirim email apply: ' . $e->getMessage());
}

if ($admin) {
    try {
        $admin->notify(
            (new NewJobApplicationNotification($application))
                ->delay(now()->addSeconds(10)) // ⬅️ jeda 10 detik
        );
    } catch (\Throwable $e) {
        \Log::warning('Gagal kirim notif admin: '.$e->getMessage());
    }
}

    return back()->with('ok', 'Lamaran kamu sudah terkirim.');
}

public function update(Request $request, Application $application)
{
    $request->validate([
        'status' => 'required|in:Pending,Accepted,Rejected',
    ]);

    $application->update([
        'status' => $request->status,
    ]);

    $user = $application->user;
    $user->notify(new ApplicationStatusUpdatedNotification($application));

    return back()->with('ok', 'Status pelamar diperbarui.');
}

    public function export(JobVacancy $job)
    {
        return Excel::download(
            new ApplicationsExport($job),
            'applications-job-' . $job->id . '.xlsx'
        );
    }

        public function myApplications()
    {
        $user = Auth::user();

        $applications = Application::with('job')   // load relasi job agar tidak N+1
            ->where('user_id', $user->id)
            ->latest()
            ->get();

        return view('applications.mine', compact('applications'));
    }
}