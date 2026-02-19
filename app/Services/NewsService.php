<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;

use Illuminate\Support\Facades\Log;

class NewsService
{
    protected $apiKey;
    protected $baseUrl = 'https://newsapi.org/v2/';

    public function __construct()
    {
        $this->apiKey = config('services.newsapi.key');
    }

    public function fetchLatestNews($category = null, $query = null)
    {
        $cacheKey = "news_" . ($category ?? 'all') . "_" . ($query ?? 'recent');
        
        return Cache::remember($cacheKey, now()->addMinutes(15), function () use ($category, $query) {
            $params = [
                'apiKey' => $this->apiKey,
                'pageSize' => 20,
            ];

            if ($category) {
                $params['category'] = $category;
            }

            if ($query) {
                $params['q'] = $query;
                $params['language'] = 'en'; 
            } else {
                $params['country'] = 'us';
            }

            $url = $this->baseUrl . ($query ? 'everything' : 'top-headlines');
            Log::info("NewsAPI Request: $url", $params);

            $response = Http::get($url, $params);

            if ($response->successful()) {
                Log::info("NewsAPI Response: Success", ['totalResults' => $response->json()['totalResults'] ?? 0]);
                return $response->json()['articles'] ?? [];
            }

            Log::error("NewsAPI Error: " . $response->status(), $response->json());
            return [];
        });
    }

    public function fetchCategories()
    {
        return [
            'business',
            'entertainment',
            'general',
            'health',
            'science',
            'sports',
            'technology'
        ];
    }
}
