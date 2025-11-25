<?php

namespace App\Console\Commands;

use App\Models\Product;
use App\Models\ProductRecommendation;
use App\Services\RecommendationService;
use Illuminate\Console\Command;

class GenerateProductRecommendations extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'recommendations:generate';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate product recommendations using the Python service.';

    /**
     * Execute the console command.
     */
    public function handle(RecommendationService $recommendationService)
    {
        $this->info('Fetching products for recommendation generation...');

        $products = Product::select('id', 'description')->get();

        $productData = $products->map(function ($product) {
            return [
                'id' => (string) $product->id, // Ensure ID is a string for the API
                'description' => $product->description,
            ];
        })->toArray();

        try {
            $this->info('Sending product data to the recommendation service...');
            $recommendations = $recommendationService->getRecommendations($productData);

            if (!$recommendations) {
                $this->error('Failed to retrieve recommendations from the service.');
                return Command::FAILURE;
            }

            // Clear existing recommendations
            ProductRecommendation::truncate();

            $this->info('Storing new recommendations...');
            foreach ($recommendations as $productRecommendation) {
                foreach ($productRecommendation['similar_products'] as $similarProduct) {
                    // Find the product models to ensure foreign key constraints are met
                    $originalProduct = Product::find($productRecommendation['product_id']);
                    $recommendedProduct = Product::find($similarProduct['id']);

                    if ($originalProduct && $recommendedProduct) {
                        ProductRecommendation::create([
                            'product_id' => $originalProduct->id,
                            'recommended_product_id' => $recommendedProduct->id,
                            'similarity_score' => $similarProduct['score'],
                        ]);
                    }
                }
            }

            $this->info('Product recommendations generated and stored successfully.');
            return Command::SUCCESS;
        } catch (\Exception $e) {
            $this->error('Error generating recommendations: ' . $e->getMessage());
            return Command::FAILURE;
        }
    }
}
