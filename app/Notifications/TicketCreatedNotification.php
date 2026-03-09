<?php

namespace App\Notifications;

use App\Models\Ticket;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class TicketCreatedNotification extends Notification
{
    use Queueable;

    public Ticket $ticket;

    public function __construct(Ticket $ticket)
    {
        $this->ticket = $ticket;
    }

    public function via($notifiable)
    {
        return ['mail', 'database']; // email + in-app
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('🎫 Nouveau ticket soumis')
            ->greeting('Bonjour ' . $notifiable->name . ',')
            ->line('Un nouveau ticket a été soumis.')
            ->line('Sujet : ' . $this->ticket->subject)
            ->line('Service : ' . $this->ticket->service->name)
            ->action('Voir le ticket', url('/admin/dashboard')) // ou vers les détails si tu veux
            ->line('Merci de traiter la demande rapidement.');
    }

    public function toArray($notifiable)
    {
        return [
            'ticket_id' => $this->ticket->id,
            'subject' => $this->ticket->subject,
            'service' => $this->ticket->service->name,
        ];
    }
}
