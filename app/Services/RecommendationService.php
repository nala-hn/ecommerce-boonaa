<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class RecommendationService
{
    protected $apiUrl;

    public function __construct()
    {
        $this->apiUrl = 'https://tf-idf-eight.vercel.app/api/recommend';
    }

    public function getRecommendations(array $products)
    {
        try {
            $response = Http::withoutVerifying()->withHeaders([
                'Content-Type' => 'application/json',
            ])->post($this->apiUrl, [
                'products' => $products,
            ]);

            if ($response->successful()) {
                return $response->json()['recommendations'];
            }

            Log::error('Failed to get recommendations from TF-IDF API.', [
                'status' => $response->status(),
                'response' => $response->body(),
            ]);

            return null;
        } catch (\Exception $e) {
            Log::error('Exception while calling TF-IDF API.', [
                'message' => $e->getMessage(),
            ]);

            return null;
        }
    }
}