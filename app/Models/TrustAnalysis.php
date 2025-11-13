<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TrustAnalysis extends Model
{
    // Disable default created_at and updated_at timestamps
    public $timestamps = false;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'trust_analysis';

    /**
     * The primary key associated with the table.
     *
     * @var string
     */
    protected $primaryKey = 'article_id';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'article_id',
        'score',
        'description',
        'created_at',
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
            'score' => 'integer',
        ];
    }

    /**
     * Get the article this trust analysis belongs to.
     */
    public function article(): BelongsTo
    {
        return $this->belongsTo(Article::class);
    }

    /**
     * Check if the trust score is high (75 or above).
     */
    public function isHighTrust(): bool
    {
        return $this->score >= 75;
    }

    /**
     * Check if the trust score is medium (50-74).
     */
    public function isMediumTrust(): bool
    {
        return $this->score >= 50 && $this->score < 75;
    }

    /**
     * Check if the trust score is low (below 50).
     */
    public function isLowTrust(): bool
    {
        return $this->score < 50;
    }
}
