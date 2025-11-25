<?php

namespace App\Console\Commands;

use App\Models\Product;
use App\Models\User;
use App\Models\UserProductRecommendation;
use App\Services\RecommendationService;
use Illuminate\Console\Command;

class GenerateUserRecommendations extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'recommendations:generate-user';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate personalized product recommendations for users based on their preferences.';

    /**
     * Execute the console command.
     */
    public function handle(RecommendationService $recommendationService)
    {
        $this->info('Starting personalized recommendation generation...');

        $products = Product::select('id', 'description')->get();
        $usersWithPreferences = User::whereHas('preference', function ($query) {
            $query->whereNotNull('preference_string');
        })->with('preference')->get();

        if ($products->isEmpty()) {
            $this->warn('No products found. Skipping recommendation generation.');
            return Command::SUCCESS;
        }

        if ($usersWithPreferences->isEmpty()) {
            $this->info('No users with preferences found. Skipping recommendation generation.');
            return Command::SUCCESS;
        }

        foreach ($usersWithPreferences as $user) {
            $this->info("Generating recommendations for user: {$user->name} (ID: {$user->id})");

            $productData = $products->map(function ($product) {
                return [
                    'id' => (string) $product->id,
                    'description' => $product->description,
                ];
            })->toArray();

            // Add user preference string as a "product" to compare against
            $userPreferenceData = [
                'id' => 'user_preference_' . $user->id,
                'description' => $user->preference->preference_string,
            ];
            $combinedData = array_merge($productData, [$userPreferenceData]);

            try {
                $recommendations = $recommendationService->getRecommendations($combinedData);

                if (!$recommendations) {
                    $this->error("Failed to retrieve recommendations for user ID: {$user->id}");
                    continue;
                }

                $userPreferenceResult = collect($recommendations)->firstWhere('product_id', $userPreferenceData['id']);

                if ($userPreferenceResult && !empty($userPreferenceResult['similar_products'])) {
                    UserProductRecommendation::where('user_id', $user->id)->delete();

                    foreach ($userPreferenceResult['similar_products'] as $similarProduct) {
                        if ($similarProduct['score'] > 0) {
                            UserProductRecommendation::create([
                                'user_id' => $user->id,
                                'product_id' => $similarProduct['id'],
                                'similarity_score' => $similarProduct['score'],
                            ]);
                        }
                    }
                    $this->info("Stored recommendations for user ID: {$user->id}");
                }
            } catch (\Exception $e) {
                $this->error("Error generating recommendations for user ID {$user->id}: " . $e->getMessage());
            }
        }

        $this->info('Personalized recommendation generation finished.');
        return Command::SUCCESS;
    }
}
