<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BugReport extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'game_id',
        'developer_id',
        'title',
        'description',
        'status',
    ];

    /**
     * The user who reported the bug.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * The game related to this bug (optional).
     */
    public function game()
    {
        return $this->belongsTo(Game::class);
    }

    /**
     * The developer assigned to this bug (optional).
     */
    public function developer()
    {
        return $this->belongsTo(User::class, 'developer_id');
    }
}
