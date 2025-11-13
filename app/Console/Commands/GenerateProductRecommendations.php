<?php

namespace App\Console\Commands;

use App\Models\Product;
use App\Models\ProductRecommendation;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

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
    public function handle()
    {
        $this->info('Fetching products for recommendation generation...');

        $products = Product::select('id', 'description')->get();

        $productData = $products->map(function ($product) {
            return [
                'id' => $product->id,
                'description' => $product->description,
            ];
        })->toArray();

        $recommendationServiceUrl = config('services.recommendation.url');

        if (!$recommendationServiceUrl) {
            $this->error('Recommendation service URL is not configured. Please set RECOMMENDATION_SERVICE_URL in your .env file.');
            return Command::FAILURE;
        }

        try {
            $this->info('Sending product data to Python recommendation service...');
            $response = Http::post($recommendationServiceUrl . '/train', [
                'products' => $productData,
            ]);

            $response->throw(); // Throw an exception if a client or server error occurred.

            $recommendations = $response->json('recommendations');

            // Clear existing recommendations
            ProductRecommendation::truncate();

            $this->info('Storing new recommendations...');
            foreach ($recommendations as $productRecommendation) {
                foreach ($productRecommendation['similar_products'] as $similarProduct) {
                    ProductRecommendation::create([
                        'product_id' => $productRecommendation['product_id'],
                        'recommended_product_id' => $similarProduct['id'],
                        'similarity_score' => $similarProduct['score'],
                    ]);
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
