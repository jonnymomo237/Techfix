<?php

namespace App\Notifications;

use App\Models\JobRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class JobRequestPosted extends Notification
{
    use Queueable;

    protected JobRequest $jobRequest;

    public function __construct(JobRequest $jobRequest)
    {
        $this->jobRequest = $jobRequest;
    }

    public function via($notifiable)
    {
        return ['database', 'mail'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('New Job Request')
            ->greeting('Hello ' . ($notifiable->first_name ?? $notifiable->name))
            ->line("A new job request has been posted: {$this->jobRequest->title}")
            ->line('Preferred date: ' . $this->jobRequest->preferred_date)
            ->line('Description: ' . ($this->jobRequest->description ?? '—'))
            ->action('View Job Requests', url(route('technician.jobs.available')))
            ->line('Submit a quote if you can take this job.');
    }

    public function toArray($notifiable)
    {
        return [
            'job_request_id' => $this->jobRequest->id,
            'title' => $this->jobRequest->title,
            'description' => $this->jobRequest->description,
            'preferred_date' => (string) $this->jobRequest->preferred_date,
            'client_id' => $this->jobRequest->client_id,
            'category_id' => $this->jobRequest->category_id,
        ];
    }
}
