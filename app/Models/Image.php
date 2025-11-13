<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Image extends Model
{
    // Disable default created_at and updated_at timestamps
    public $timestamps = false;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'image';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'file_path',
        'uploader_id',
        'alt_text',
    ];

    /**
     * Get the user who uploaded this image.
     */
    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploader_id');
    }

    /**
     * Get all users using this as their profile image.
     */
    public function usersWithProfileImage(): HasMany
    {
        return $this->hasMany(User::class, 'profile_image_id');
    }

    /**
     * Get all users using this as their profile banner.
     */
    public function usersWithProfileBanner(): HasMany
    {
        return $this->hasMany(User::class, 'profile_banner_id');
    }

    /**
     * Get all articles using this as their cover image.
     */
    public function articles(): HasMany
    {
        return $this->hasMany(Article::class, 'cover_img_id');
    }
}
