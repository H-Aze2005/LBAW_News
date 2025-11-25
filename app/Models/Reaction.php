<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Reaction extends Model
{
    // Disable default created_at and updated_at timestamps
    public $timestamps = false;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'reaction';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'article_id',
        'type',
        'created_at',
        'comment_id',
    ];

    /**
     * The attributes that should be cast to a specific type.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
        ];
    }

    /**
     * Get the user who made this reaction.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the article this reaction is for.
     */
    public function article(): BelongsTo
    {
        return $this->belongsTo(Article::class);
    }

    /**
     * Check if reaction is an upvote.
     */
    public function isUpvote(): bool
    {
        return $this->type === 'upvote';
    }

    /**
     * Check if reaction is a downvote.
     */
    public function isDownvote(): bool
    {
        return $this->type === 'downvote';
    }

    /**
     * Check if reaction is a favorite.
     */
    public function isFavorite(): bool
    {
        return $this->type === 'favorite';
    }
}
