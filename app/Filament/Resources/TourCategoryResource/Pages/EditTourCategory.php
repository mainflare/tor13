<?php

namespace App\Filament\Resources\TourCategoryResource\Pages;

use App\Filament\Resources\TourCategoryResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditTourCategory extends EditRecord
{
    protected static string $resource = TourCategoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

    protected function afterSave(): void
    {
        $this->handleImageUploads();
    }

    protected function handleImageUploads(): void
    {
        $images = $this->form->getState()['images'] ?? [];

        // Clear existing images in the 'images' collection
        $this->record->clearMediaCollection('images');

        // Add new images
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

    protected function mutateFormDataBeforeFill(array $data): array
    {
        // Load existing images for editing
        $existingImages = $this->record->media()->where('collection_name', 'images')->get();
        $data['images'] = $existingImages->map(function ($media) {
            return $media->path;
        })->toArray();

        return $data;
    }
}