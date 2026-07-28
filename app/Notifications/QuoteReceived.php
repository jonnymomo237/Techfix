<?php

namespace App\Notifications;

use App\Models\Devis;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class QuoteReceived extends Notification
{
    use Queueable;

    protected Devis $devis;

    public function __construct(Devis $devis)
    {
        $this->devis = $devis;
    }

    public function via($notifiable)
    {
        return ['database', 'mail'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('New Quote Received')
            ->greeting('Hello ' . ($notifiable->first_name ?? $notifiable->name))
            ->line("You have received a quote for: {$this->devis->scope_of_work}")
            ->line('Total: ' . number_format($this->devis->total_amount))
            ->action('View Quote', url(route('devis.show', $this->devis)))
            ->line('Respond to accept or request modifications.');
    }

    public function toArray($notifiable)
    {
        return [
            'devis_id' => $this->devis->id,
            'technician_id' => $this->devis->technician_id,
            'total_amount' => $this->devis->total_amount,
            'scope_of_work' => $this->devis->scope_of_work,
        ];
    }
}
