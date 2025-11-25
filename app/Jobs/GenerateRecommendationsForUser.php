<?php

namespace App\Jobs;

use App\Models\Product;
use App\Models\User;
use App\Models\UserProductRecommendation;
use App\Services\RecommendationService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class GenerateRecommendationsForUser implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $user;

    /**
     * Create a new job instance.
     */
    public function __construct(User $user)
    {
        $this->user = $user;
    }

    /**
     * Execute the job.
     */
    public function handle(RecommendationService $recommendationService): void
    {
        Log::info("Generating recommendations for user: {$this->user->name} (ID: {$this->user->id})");

        $products = Product::select('id', 'description')->get();

        if ($products->isEmpty()) {
            Log::warning('No products found. Skipping recommendation generation.');
            return;
        }

        $productData = $products->map(function ($product) {
            return [
                'id' => (string) $product->id,
                'description' => $product->description,
            ];
        })->toArray();

        $userPreferenceData = [
            'id' => 'user_preference_' . $this->user->id,
            'description' => $this->user->preference->preference_string,
        ];
        $combinedData = array_merge($productData, [$userPreferenceData]);

        try {
            $recommendations = $recommendationService->getRecommendations($combinedData);

            if (!$recommendations) {
                Log::error("Failed to retrieve recommendations for user ID: {$this->user->id}");
                return;
            }

            $userPreferenceResult = collect($recommendations)->firstWhere('product_id', $userPreferenceData['id']);

            if ($userPreferenceResult && !empty($userPreferenceResult['similar_products'])) {
                UserProductRecommendation::where('user_id', $this->user->id)->delete();

                foreach ($userPreferenceResult['similar_products'] as $similarProduct) {
                    if ($similarProduct['score'] > 0) {
                        UserProductRecommendation::create([
                            'user_id' => $this->user->id,
                            'product_id' => $similarProduct['id'],
                            'similarity_score' => $similarProduct['score'],
                        ]);
                    }
                }
                Log::info("Stored recommendations for user ID: {$this->user->id}");
            }
        } catch (\Exception $e) {
            Log::error("Error generating recommendations for user ID {$this->user->id}: " . $e->getMessage());
        }
    }
}
