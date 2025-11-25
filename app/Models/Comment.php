<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Comment extends Model
{
    // Disable default created_at and updated_at timestamps
    public $timestamps = false;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'comment';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'article_id',
        'parent_comment_id',
        'content',
        'status',
        'created_at',
        'last_update',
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
            'last_update' => 'datetime',
        ];
    }

    /**
     * Get the user who wrote this comment.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the article this comment belongs to.
     */
    public function article(): BelongsTo
    {
        return $this->belongsTo(Article::class);
    }

    /**
     * Get the parent comment if this is a reply.
     */
    public function parentComment(): BelongsTo
    {
        return $this->belongsTo(Comment::class, 'parent_comment_id');
    }

    /**
     * Get all replies to this comment.
     */
    public function replies(): HasMany
    {
        return $this->hasMany(Comment::class, 'parent_comment_id')->orderBy('created_at');
    }

    /**
     * Check if comment is visible.
     */
    public function isVisible(): bool
    {
        return $this->status === 'visible';
    }

    /**
     * Check if comment is hidden.
     */
    public function isHidden(): bool
    {
        return $this->status === 'hidden';
    }

    /**
     * Check if comment is deleted.
     */
    public function isDeleted(): bool
    {
        return $this->status === 'deleted';
    }
    
    public function displayContent()
    {
        return $this->isDeleted()
            ? $this->user->name . ' deleted this comment'
            : $this->content;
    }

    public function isReply(): bool
    {
        return $this->parent_comment_id !== null;
    }
    
    public function reactions()
    {
        return $this->hasMany(Reaction::class);
    }

    public function score()
    {
        return $this->reactions->where('type', 'upvote')->count()
             - $this->reactions->where('type', 'downvote')->count();
    }

    public function userReaction($userId)
    {
        return $this->reactions->where('user_id', $userId)->first();
    }

}
