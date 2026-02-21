<?php

namespace App\Filament\Resources\Testmonials\Pages;

use App\Filament\Resources\Testmonials\TestmonialResource;
use App\Models\Media;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class EditTestmonial extends EditRecord
{
    protected static string $resource = TestmonialResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        // Load existing image if any
        $existingMedia = $this->record->media()->first();
        if ($existingMedia) {
            $data['user_image'] = $existingMedia->path;
        }

        return $data;
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        // Handle the user_image separately before saving the testimonial
        if (isset($data['user_image'])) {
            $this->userImagePath = $data['user_image'];
            unset($data['user_image']); // Remove from testimonial data
        }

        return $data;
    }

    protected function afterSave(): void
    {
        // After testimonial is saved, handle the image upload
        if (isset($this->userImagePath)) {
            $this->handleImageUpdate($this->userImagePath);
        }
    }

    private function handleImageUpdate(string $imagePath): void
    {
        // Check if this is a new image path
        $existingMedia = $this->record->media()->first();

        if ($existingMedia && $existingMedia->path === $imagePath) {
            // Same image, no need to update
            return;
        }

        // Delete existing media if any
        if ($existingMedia) {
            // Delete the file
            Storage::disk('public')->delete($existingMedia->path);
            // Delete media record and detach from testimonial
            $this->record->detachMedia($existingMedia->id);
            $existingMedia->delete();
        }

        // Create new media record
        $fullPath = Storage::disk('public')->path($imagePath);
        $fileName = basename($imagePath);
        $fileSize = Storage::disk('public')->size($imagePath);
        $mimeType = mime_content_type($fullPath);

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
