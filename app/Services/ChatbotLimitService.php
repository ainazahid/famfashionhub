<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Auth;

class ChatbotLimitService
{
    protected $dailyLimit = 50;
    protected $cachePrefix = 'chatbot_messages_';
    protected $cacheTtl = 86400;

    const BLOCK_MESSAGE = "You've reached your daily free message limit. Sign up for unlimited access!";

    /**
     * Get user identifier and type
     */
    public function getIdentifier($request)
    {
        if (Auth::check()) {
            return ['identifier' => Auth::id(), 'type' => 'user'];
        }
        return ['identifier' => $request->ip() ?? 'unknown', 'type' => 'guest'];
    }

    /**
     * Check if user has free messages remaining
     */
    public function hasFreeMessages($identifier, $type)
    {
        $count = $this->getUsageCount($identifier);
        return $count < $this->dailyLimit;
    }

    /**
     * Get usage stats
     */
    public function getStats($identifier, $type)
    {
        $used = $this->getUsageCount($identifier);
        return [
            'daily_limit' => $this->dailyLimit,
            'used_today' => $used,
            'remaining' => max(0, $this->dailyLimit - $used),
            'type' => $type,
            'resets_at' => now()->endOfDay()->toDateTimeString()
        ];
    }

    /**
     * Increment usage
     */
    public function incrementUsage($identifier, $type)
    {
        $key = $this->getCacheKey($identifier);
        $count = Cache::get($key, 0);
        Cache::put($key, $count + 1, $this->cacheTtl);
        return true;
    }

    /**
     * Check limit (legacy method)
     */
    public function checkLimit($userId = null)
    {
        $userId = $userId ?? $this->getUserId();
        if (!$userId) return false;
        return $this->getUsageCount($userId) < $this->dailyLimit;
    }

    /**
     * Get remaining messages
     */
    public function getRemaining($userId = null)
    {
        $userId = $userId ?? $this->getUserId();
        if (!$userId) return 0;
        return max(0, $this->dailyLimit - $this->getUsageCount($userId));
    }

    /**
     * Get limit info
     */
    public function getLimitInfo($userId = null)
    {
        $userId = $userId ?? $this->getUserId();
        return [
            'daily_limit' => $this->dailyLimit,
            'used_today' => $this->getUsageCount($userId),
            'remaining' => $this->getRemaining($userId),
            'resets_at' => now()->endOfDay()->toDateTimeString()
        ];
    }

    protected function getCacheKey($userId)
    {
        $date = now()->format('Y-m-d');
        return $this->cachePrefix . $userId . '_' . $date;
    }

    protected function getUserId()
    {
        if (Auth::check()) return Auth::id();
        return request()->ip() ?? 'guest_' . uniqid();
    }

    public function getUsageCount($userId)
    {
        $key = $this->getCacheKey($userId);
        return Cache::get($key, 0);
    }

    public function resetUsage($userId = null)
    {
        $userId = $userId ?? $this->getUserId();
        if (!$userId) return false;
        $key = $this->getCacheKey($userId);
        Cache::forget($key);
        return true;
    }
}