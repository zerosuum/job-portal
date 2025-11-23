<?php

namespace App\Notifications;

use App\Models\Application;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class ApplicationStatusUpdatedNotification extends Notification implements ShouldQueue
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
        $job    = $this->application->job;
        $status = $this->application->status;

        $statusText = match ($status) {
            'Accepted' => 'Selamat! Lamaran kamu diterima. Tim HR akan menghubungi kamu untuk tahap selanjutnya.',
            'Rejected' => 'Terima kasih sudah melamar. Setelah dipertimbangkan, untuk saat ini lamaran kamu belum bisa diterima.',
            default    => 'Status lamaran kamu diperbarui menjadi: '.$status,
        };

        return (new MailMessage)
            ->subject('Status Lamaran: '.$job->title.' — '.$status)
            ->greeting('Halo '.$notifiable->name.',')
            ->line('Lowongan: '.$job->title.' ('.$job->company.')')
            ->line($statusText)
            ->line('Terima kasih sudah melamar melalui JobPortal.');
    }

public function toDatabase($notifiable): array
{
    $job    = $this->application->job;
    $status = $this->application->status;

    return [
        'job_id'    => $job->id,
        'job_title' => $job->title,
        'company'   => $job->company,
        'status'    => $status,
        'message'   => "Status lamaran kamu untuk {$job->title} di {$job->company} berubah menjadi {$status}.",
    ];
}
}