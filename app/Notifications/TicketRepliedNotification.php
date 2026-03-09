<?php

namespace App\Notifications;

use App\Models\Ticket;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class TicketRepliedNotification extends Notification
{
    use Queueable;

    public $ticket;

    public function __construct(Ticket $ticket)
    {
        $this->ticket = $ticket;
    }

    public function via($notifiable)
    {
        return ['mail']; // Tu peux ajouter 'database' si tu veux les notif in-app
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('📩 Nouvelle réponse à votre ticket')
            ->greeting('Bonjour ' . $notifiable->name)
            ->line('Une réponse a été apportée à votre ticket :')
            ->line('📌 Sujet : ' . $this->ticket->subject)
            ->line('💬 Message : ' . $this->ticket->responses()->latest()->first()->message)
            ->action('Voir mon ticket', route('client.tickets.show', $this->ticket))
            ->line('Merci d\'utiliser YamsSupport.');
    }
}
