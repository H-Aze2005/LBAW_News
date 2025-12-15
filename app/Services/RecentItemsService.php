<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use App\Models\Article;
use App\Models\User;

class RecentItemsService
{
    private const CACHE_KEY_PREFIX_ARTICLES = 'recent_articles_';
    private const CACHE_KEY_PREFIX_PROFILES = 'recent_profiles_';
    private const MAX_RECENT_ITEMS = 3;
    private const CACHE_TTL = 60 * 24 * 7; // 7 days in minutes

    /**
     * Add an article to user's recent articles
     */
    public function addRecentArticle(int $userId, int $articleId): void
    {
        $this->addRecentItem(
            self::CACHE_KEY_PREFIX_ARTICLES . $userId,
            $articleId
        );
    }

    /**
     * Add a profile to user's recent profiles
     */
    public function addRecentProfile(int $userId, int $profileId): void
    {
        // Don't track if viewing own profile
        if ($userId === $profileId) {
            return;
        }

        $this->addRecentItem(
            self::CACHE_KEY_PREFIX_PROFILES . $userId,
            $profileId
        );
    }

    /**
     * Get user's recent articles with full article data
     */
    public function getRecentArticles(?int $userId): array
    {
        if (!$userId) {
            return [];
        }

        $cacheKey = self::CACHE_KEY_PREFIX_ARTICLES . $userId;
        $articleIds = Cache::get($cacheKey, []);

        if (empty($articleIds)) {
            return [];
        }

        return Article::whereIn('id', $articleIds)
            ->where('status', 'published')
            ->with(['author:id,name,username', 'coverImage:id,file_path'])
            ->get()
            ->sortBy(function ($article) use ($articleIds) {
                return array_search($article->id, $articleIds);
            })
            ->values()
            ->all();
    }

    /**
     * Get user's recent profiles with full user data
     */
    public function getRecentProfiles(?int $userId): array
    {
        if (!$userId) {
            return [];
        }

        $cacheKey = self::CACHE_KEY_PREFIX_PROFILES . $userId;
        $profileIds = Cache::get($cacheKey, []);

        if (empty($profileIds)) {
            return [];
        }

        return User::whereIn('id', $profileIds)
            ->where('status', 'active')
            ->select(['id', 'name', 'username', 'profile_image_id'])
            ->with('profileImage:id,file_path')
            ->get()
            ->sortBy(function ($user) use ($profileIds) {
                return array_search($user->id, $profileIds);
            })
            ->values()
            ->all();
    }

    /**
     * Clear user's recent articles
     */
    public function clearRecentArticles(int $userId): void
    {
        $cacheKey = self::CACHE_KEY_PREFIX_ARTICLES . $userId;
        Cache::forget($cacheKey);
    }

    /**
     * Clear user's recent profiles
     */
    public function clearRecentProfiles(int $userId): void
    {
        $cacheKey = self::CACHE_KEY_PREFIX_PROFILES . $userId;
        Cache::forget($cacheKey);
    }

    /**
     * Generic method to add a recent item
     */
    private function addRecentItem(string $cacheKey, int $itemId): void
    {
        $recentItems = Cache::get($cacheKey, []);

        // Remove item if it already exists
        $recentItems = array_filter($recentItems, fn($id) => $id !== $itemId);

        // Add item to beginning of array
        array_unshift($recentItems, $itemId);

        // Keep only the most recent items
        $recentItems = array_slice($recentItems, 0, self::MAX_RECENT_ITEMS);

        // Store in cache
        Cache::put($cacheKey, $recentItems, self::CACHE_TTL);
    }
}