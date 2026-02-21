<?php

namespace App\Filament\Resources\Testmonials\Pages;

use App\Filament\Resources\Testmonials\TestmonialResource;
use App\Models\Media;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CreateTestmonial extends CreateRecord
{
    protected static string $resource = TestmonialResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // Handle the user_image separately before creating the testimonial
        if (isset($data['user_image'])) {
            $this->userImagePath = $data['user_image'];
            unset($data['user_image']); // Remove from testimonial data
        }

        return $data;
    }

    protected function afterCreate(): void
    {
        // After testimonial is created, handle the image upload
        if (isset($this->userImagePath)) {
            $this->handleImageUpload($this->userImagePath);
        }
    }

    private function handleImageUpload(string $imagePath): void
    {
        // Get file info
        $fullPath = Storage::disk('public')->path($imagePath);
        $fileName = basename($imagePath);
        $fileSize = Storage::disk('public')->size($imagePath);

        // Get mime type using PHP's built-in function
        $mimeType = mime_content_type($fullPath);

        // Create media record
        $media = Media::create([
            'uuid' => Str::uuid(),
            'model_type' => 'App\Models\Testmonial',
            'file_name' => $fileName,
            'disk' => 'public',
            'path' => $imagePath,
            'size' => $fileSize,
            'mime_type' => $mimeType,
            'collection_name' => 'user_image',
            'order_index' => 0,
            'custom_properties' => [],
            'generated_conversions' => [],
        ]);

        // Attach media to testimonial
        $this->record->attachMedia($media->id, 0);
    }
}
