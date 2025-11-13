<?php

namespace App\Http\Controllers;

use App\Models\ProductImage;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;

class ImageMigrationController extends Controller
{
    public function migrate()
    {
        $oldDisk = Storage::disk('local'); // This refers to 'app/private'
        $newDisk = Storage::disk('public'); // This refers to 'app/public'

        $migratedCount = 0;
        $failedCount = 0;

        $productImages = ProductImage::all();

        foreach ($productImages as $image) {
            // Extract the filename from the stored path
            // Example path: public/products/xeDdlbZZlnTaAkS63W7AISuSYvRENilYIC8SLSsX.png
            $filename = basename($image->path);

            // Construct the old full path in the 'private' storage
            $oldPathInPrivate = 'public/products/' . $filename; // Relative to storage/app/private

            // Construct the new full path in the 'public' storage
            $newPathInPublic = 'products/' . $filename; // Relative to storage/app/public

            // Check if the file exists in the old (private) location
            if ($oldDisk->exists($oldPathInPrivate)) {
                // Read the file content from the old location
                $fileContent = $oldDisk->get($oldPathInPrivate);

                // Store the file content to the new (public) location
                if ($newDisk->put($newPathInPublic, $fileContent)) {
                    // Delete the old file from the private storage
                    $oldDisk->delete($oldPathInPrivate);

                    // Update the database record with the new public path
                    $image->path = $newDisk->url($newPathInPublic);
                    $image->save();
                    $migratedCount++;
                } else {
                    $failedCount++;
                    // Log error if file could not be moved
                    \Log::error("Failed to move image: {$oldPathInPrivate} to {$newPathInPublic}");
                }
            } else {
                // If the file doesn't exist in the old private path, check if it's already in the public path
                if ($newDisk->exists($newPathInPublic)) {
                    // If it exists in public, ensure the database path is correct
                    if ($image->path !== $newDisk->url($newPathInPublic)) {
                        $image->path = $newDisk->url($newPathInPublic);
                        $image->save();
                        $migratedCount++;
                    }
                } else {
                    $failedCount++;
                    \Log::warning("Image file not found in old or new path: {$oldPathInPrivate}");
                }
            }
        }

        return response()->json([
            'message' => 'Image migration completed.',
            'migrated_count' => $migratedCount,
            'failed_count' => $failedCount,
        ]);
    }
}
