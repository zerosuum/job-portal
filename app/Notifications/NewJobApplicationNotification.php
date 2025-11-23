<?php

namespace App\Notifications;

use App\Models\Application;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Log;

class NewJobApplicationNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public Application $application;

    public function __construct(Application $application)
    {
        $this->application = $application;
    }

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

public function toMail(object $notifiable): MailMessage
{
    Log::info('toMail admin dipanggil', [
        'admin_id'    => $notifiable->id ?? null,
        'admin_email' => $notifiable->email ?? null,
        'application_id' => $this->application->id ?? null,
    ]);

    $application = $this->application->fresh(['job', 'user']);
    $job  = $application->job;
    $user = $application->user;

    $url = route('admin.applications.index', ['job' => $job->id]);

    return (new MailMessage)
        ->subject('Lamaran Baru untuk: ' . $job->title)
        ->greeting('Halo Admin,')
        ->line('Ada pelamar baru untuk lowongan: ' . $job->title)
        ->line('Nama pelamar: ' . $user->name)
        ->line('Email pelamar: ' . $user->email)
        ->action('Lihat pelamar', $url)
        ->line('Email ini dikirim otomatis oleh JobPortal.');
}

    public function toArray(object $notifiable): array
    {
        $application = $this->application->fresh(['job', 'user']);
        $job  = $application->job;
        $user = $application->user;

        return [
            'job_id'          => $job->id,
            'job_title'       => $job->title,
            'company'         => $job->company,
            'applicant_name'  => $user->name,
            'applicant_email' => $user->email,
            'application_id'  => $application->id,
        ];
    }

    public function toDatabase($notifiable): array
    {
        $application = $this->application->fresh(['job', 'user']);
        $job  = $application->job;
        $user = $application->user;

        return [
            'job_title'    => $job->title,
            'applicant'    => $user->name,
            'applicant_id' => $user->id,
            'job_id'       => $job->id,
            'message'      => "Ada pelamar baru untuk {$job->title}",
        ];
    }
}