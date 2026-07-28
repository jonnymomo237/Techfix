<?php

namespace App\Notifications;

use App\Models\Booking;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class BookingAccepted extends Notification
{
    use Queueable;

    protected Booking $booking;

    public function __construct(Booking $booking)
    {
        $this->booking = $booking;
    }

    public function via($notifiable)
    {
        return ['database', 'mail'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('Booking Accepted')
            ->greeting('Hello ' . ($notifiable->first_name ?? $notifiable->name))
            ->line("Your booking {$this->booking->reference} has been accepted by the technician.")
            ->line('Scheduled for: ' . $this->booking->scheduled_date)
            ->action('View Booking', url(route('client.bookings')))
            ->line('Thank you for using TechFix.');
    }

    public function toArray($notifiable)
    {
        return [
            'booking_id' => $this->booking->id,
            'reference'  => $this->booking->reference,
            'technician_id' => $this->booking->technician_id,
            'service'    => $this->booking->service,
        ];
    }
}
