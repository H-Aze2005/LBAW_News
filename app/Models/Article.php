<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use App\Services\TrustScoreService;

class Article extends Model
{
    // Disable default created_at and updated_at timestamps
    public $timestamps = false;

    /**
     * Temporary flag for trust score regeneration (not saved to database)
     */
    public bool $needsTrustRegeneration = false;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'article';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'author_id',
        'title',
        'subtitle',
        'summary',
        'content',
        'cover_img_id',
        'read_time',
        'status',
        'view_count',
        'created_at',
        'publish_date',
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
            'publish_date' => 'datetime',
            'last_update' => 'datetime',
            'read_time' => 'integer',
            'view_count' => 'integer',
        ];
    }

    /**
     * Get the author of the article.
     */
    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    /**
     * Get the cover image of the article.
     */
    public function coverImage(): BelongsTo
    {
        return $this->belongsTo(Image::class, 'cover_img_id');
    }

    /**
     * Get the trust analysis for this article.
     */
    public function trustAnalysis(): HasOne
    {
        return $this->hasOne(TrustAnalysis::class);
    }

    /**
     * Get all comments for this article.
     */
    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class)->orderBy('created_at');
    }

    /**
     * Get all reactions for this article.
     */
    public function reactions(): HasMany
    {
        return $this->hasMany(Reaction::class);
    }

    /**
     * Get all tags associated with this article.
     */
    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class, 'article_tag');
    }

    /**
     * Check if article is published.
     */
    public function isPublished(): bool
    {
        return $this->status === 'published';
    }

    /**
     * Check if article is draft.
     */
    public function isDraft(): bool
    {
        return $this->status === 'draft';
    }

    /**
     * Check if article is archived.
     */
    public function isArchived(): bool
    {
        return $this->status === 'archived';
    }

    /**
     * Increment the view count.
     */
    public function incrementViewCount(): void
    {
        $this->increment('view_count');
    }

    /**
     * Check if the content has changed significantly.
     * Uses 5% character length difference as threshold.
     *
     * @param string $oldContent
     * @param string $newContent
     * @return bool
     */
    public function hasContentChangedSignificantly(string $oldContent, string $newContent): bool
    {
        $oldLength = strlen($oldContent);
        $newLength = strlen($newContent);
        
        if ($oldLength === 0) {
            return $newLength > 0;
        }

        // Check if content length differs by more than 5%
        $lengthDiff = abs($oldLength - $newLength) / $oldLength;
        
        return $lengthDiff > 0.05;
    }

    /**
     * On article update generate trust score.
     */
    protected static function booted(): void
    {
        // Listen for article updates (after they're saved)
        static::updated(function (Article $article) {
            $trustScoreService = app(TrustScoreService::class);
            
            // Only proceed if article is published and requires trust score
            if ($article->status !== 'published' || !$trustScoreService->requiresTrustScore($article)) {
                return;
            }

            $shouldRegenerate = false;

            // Check if content changed significantly
            if ($article->wasChanged('content')) {
                $oldContent = $article->getOriginal('content') ?? '';
                $newContent = $article->content;
                
                if ($article->hasContentChangedSignificantly($oldContent, $newContent)) {
                    $shouldRegenerate = true;
                }
            }
            
            // Also check if just published (status change to published)
            if ($article->wasChanged('status')) {
                $originalStatus = $article->getOriginal('status');
                if ($originalStatus !== 'published' && $article->status === 'published') {
                    $shouldRegenerate = true;
                }
            }

            // Regenerate trust score if needed
            if ($shouldRegenerate) {
                $trustScoreService->generateTrustScore($article, true);
            }
        });
    }
}
