<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use App\Models\Tag;

class RecentTagsService
{
    private const CACHE_KEY_PREFIX = 'recent_tags_';
    private const MAX_RECENT_TAGS = 3;
    private const CACHE_TTL = 60 * 24 * 7; // 7 days in minutes

    /**
     * Add a tag to user's recent tags
     */
    public function addRecentTag(int $userId, int $tagId): void
    {
        $cacheKey = self::CACHE_KEY_PREFIX . $userId;
        $recentTags = Cache::get($cacheKey, []);

        // Remove tag if it already exists
        $recentTags = array_filter($recentTags, fn($id) => $id !== $tagId);

        // Add tag to beginning of array
        array_unshift($recentTags, $tagId);

        // Keep only the most recent tags
        $recentTags = array_slice($recentTags, 0, self::MAX_RECENT_TAGS);

        // Store in cache
        Cache::put($cacheKey, $recentTags, self::CACHE_TTL);
    }

    /**
     * Get user's recent tags with full tag data
     */
    public function getRecentTags(?int $userId): array
    {
        if (!$userId) {
            return [];
        }

        $cacheKey = self::CACHE_KEY_PREFIX . $userId;
        $tagIds = Cache::get($cacheKey, []);

        if (empty($tagIds)) {
            return [];
        }

        // Fetch tags from database maintaining order
        return Tag::whereIn('id', $tagIds)
            ->get()
            ->sortBy(function ($tag) use ($tagIds) {
                return array_search($tag->id, $tagIds);
            })
            ->values()
            ->all();
    }

    /**
     * Clear user's recent tags
     */
    public function clearRecentTags(int $userId): void
    {
        $cacheKey = self::CACHE_KEY_PREFIX . $userId;
        Cache::forget($cacheKey);
    }
}