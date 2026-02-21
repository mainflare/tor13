<?php

namespace App\Filament\Resources\TourResource\Pages;

use App\Filament\Resources\TourResource;
use Filament\Resources\Pages\CreateRecord;
use App\Models\Media;
use App\Models\Mediaable;

class CreateTour extends CreateRecord
{
    protected static string $resource = TourResource::class;

    protected function afterCreate(): void
    {
        $this->handleMediaUpload();
    }

    private function handleMediaUpload(): void
    {
        // Get only the images field to avoid RichEditor type conflicts
        $images = $this->form->getComponent('images')?->getState() ?? [];

        if (!empty($images)) {
            foreach ($images as $index => $uploadedPath) {
                // Ensure consistent path format (add tours prefix if missing)
                $normalizedPath = str_starts_with($uploadedPath, 'tours/')
                    ? $uploadedPath
                    : 'tours/' . basename($uploadedPath);

                // Check if this is a new upload or existing file
                $existingMedia = Media::where('path', $normalizedPath)
                    ->orWhere('path', $uploadedPath)
                    ->first();

                if ($existingMedia) {
                    // Re-associate existing media
                    Mediaable::create([
                        'media_id' => $existingMedia->id,
                        'model_type' => \App\Models\Tour::class,
                        'model_id' => $this->record->id,
                        'order_index' => $index,
                    ]);
                } else {
                    // Handle new upload - ensure path exists
                    $actualPath = \Illuminate\Support\Facades\Storage::disk('public')->exists($uploadedPath)
                        ? $uploadedPath
                        : $normalizedPath;

                    $fullPath = storage_path('app/public/' . $actualPath);

                    $media = Media::create([
                        'uuid' => \Illuminate\Support\Str::uuid(),
                        'model_type' => \App\Models\Tour::class,
                        'file_name' => basename($actualPath),
                        'disk' => 'public',
                        'path' => $actualPath,
                        'size' => file_exists($fullPath) ? filesize($fullPath) : 0,
                        'mime_type' => file_exists($fullPath) ? mime_content_type($fullPath) : null,
                        'collection_name' => 'images',
                        'order_index' => $index,
                    ]);

                    Mediaable::create([
                        'media_id' => $media->id,
                        'model_type' => \App\Models\Tour::class,
                        'model_id' => $this->record->id,
                        'order_index' => $index,
                    ]);
                }
            }
        }
    }
}
