<?php

namespace App\Notifications;

use App\Models\Booking;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class BookingRequested extends Notification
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
            ->subject('New Booking Request')
            ->greeting('Hello ' . ($notifiable->first_name ?? $notifiable->name))
            ->line("You have a new booking request: {$this->booking->reference} for {$this->booking->service}.")
            ->line('Scheduled for: ' . $this->booking->scheduled_date)
            ->line('Job description: ' . ($this->booking->notes ?? '—'))
            ->action('View Booking', url(route('technician.bookings')))
            ->line('Respond to the booking to notify the client.');
    }

    public function toArray($notifiable)
    {
        return [
            'booking_id' => $this->booking->id,
            'reference'  => $this->booking->reference,
            'client_id'  => $this->booking->client_id,
            'service'    => $this->booking->service,
            'scheduled_date' => (string) $this->booking->scheduled_date,
            'description' => $this->booking->notes,
        ];
    }
}
