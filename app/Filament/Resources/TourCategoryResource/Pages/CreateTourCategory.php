<?php

namespace App\Filament\Resources\TourCategoryResource\Pages;

use App\Filament\Resources\TourCategoryResource;
use Filament\Resources\Pages\CreateRecord;

class CreateTourCategory extends CreateRecord
{
    protected static string $resource = TourCategoryResource::class;

    protected function afterCreate(): void
    {
        $this->handleImageUploads();
    }

    protected function handleImageUploads(): void
    {
        $images = $this->form->getState()['images'] ?? [];

        if (!empty($images)) {
            foreach ($images as $index => $imagePath) {
                // Create media record manually since we're using our custom system
                $media = \App\Models\Media::create([
                    'uuid' => \Illuminate\Support\Str::uuid(),
                    'model_type' => \App\Models\TourCategory::class,
                    'file_name' => basename($imagePath),
                    'disk' => 'public',
                    'path' => str_replace('storage/', '', $imagePath),
                    'size' => 0, // We can get actual size if needed
                    'mime_type' => 'image/jpeg', // Default, can be detected
                    'collection_name' => 'images',
                    'order_index' => $index,
                    'custom_properties' => json_encode([]),
                    'generated_conversions' => json_encode([])
                ]);

                // Create mediaable relationship
                \App\Models\Mediaable::create([
                    'media_id' => $media->id,
                    'model_type' => \App\Models\TourCategory::class,
                    'model_id' => $this->record->id,
                    'order_index' => $index
                ]);
            }
        }
    }
}