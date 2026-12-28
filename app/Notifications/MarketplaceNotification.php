<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/** Hem e-posta (kuyrukta) hem site içi bildirim (anında) gönderen ortak sınıf. */
abstract class MarketplaceNotification extends Notification implements ShouldQueue
{
    use Queueable;

    abstract public function title(): string;

    abstract public function body(): string;

    abstract public function url(): string;

    /** @return list<string> */
    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    /** @return array<string, string> */
    public function viaConnections(): array
    {
        return ['database' => 'sync'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject($this->title())
            ->greeting('Merhaba '.($notifiable->name ?? '').',')
            ->line($this->body())
            ->action('Ayrıntıları gör', $this->url())
            ->salutation('Sevgiler, '.config('app.name'));
    }

    /** @return array<string, string> */
    public function toArray(object $notifiable): array
    {
        return ['title' => $this->title(), 'body' => $this->body(), 'url' => $this->url()];
    }
}
