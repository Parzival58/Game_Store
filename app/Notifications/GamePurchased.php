<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\DatabaseMessage;

class GamePurchased extends Notification
{
    use Queueable;

    protected $game;

    public function __construct($game)
    {
        $this->game = $game;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toDatabase($notifiable)
    {
        return [
            'message' => "You have successfully purchased '{$this->game->name}'.",
            'game_id' => $this->game->id,
            'type' => 'purchase'
        ];
    }
}
