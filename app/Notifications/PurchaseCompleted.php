<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class PurchaseCompleted extends Notification
{
    use Queueable;

    public $games; // Collection of Game models

    /**
     * Create a new notification instance.
     *
     * @param  \Illuminate\Support\Collection  $games
     */
    public function __construct($games)
    {
        $this->games = $games;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function via($notifiable)
    {
        return ['database', 'mail']; // stores in database and sends email
    }

    /**
     * Get the mail representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return \Illuminate\Notifications\Messages\MailMessage
     */
    public function toMail($notifiable)
    {
        $titles = $this->games->pluck('title')->implode(', ');

        return (new MailMessage)
                    ->subject('Purchase Completed')
                    ->line("You have successfully purchased the following game(s): $titles")
                    ->action('Go to Library', url('/library'))
                    ->line('Thank you for your purchase!');
    }

    /**
     * Get the array representation of the notification for database storage.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function toDatabase($notifiable)
    {
        return [
            'message' => 'You purchased the following game(s): ' . $this->games->pluck('title')->implode(', '),
            'games' => $this->games->pluck('id')->toArray(),
        ];
    }
}
