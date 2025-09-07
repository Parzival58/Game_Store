<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class GameOnSale extends Notification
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
            'message' => "Your wishlist game '{$this->game->title}' is now on sale!",
            'game_id' => $this->game->id,
            'type' => 'sale',
        ];
    }
}
