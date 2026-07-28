<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use App\Models\Booking;

class BookingStatusNotification extends Notification
{
    use Queueable;

    public Booking $booking;
    public string $status;

    public function __construct(Booking $booking, string $status)
    {
        $this->booking = $booking;
        $this->status = $status; // 'awaiting_confirmation' or 'completed'
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toArray($notifiable)
    {
        $message = $this->status === 'completed'
            ? 'Your booking has been marked completed. Please leave a review.'
            : 'Your technician marked the job complete. Please confirm completion.';

        $action = $this->status === 'completed'
            ? route('client.review.form', $this->booking)
            : route('job-completions.show', $this->booking);

        return [
            'booking_id' => $this->booking->id,
            'message'    => $message,
            'action_url' => $action,
            'status'     => $this->status,
        ];
    }
}
