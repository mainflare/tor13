<?php

namespace App\Filament\Resources\Countries\Pages;

use App\Filament\Resources\Countries\CountryResource;
use App\Models\Media;
use App\Models\Mediaable;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditCountry extends EditRecord
{
    protected static string $resource = CountryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        // Load existing images
        $existingImages = Mediaable::where('mediaables.model_type', \App\Models\Country::class)
            ->where('mediaables.model_id', $this->record->id)
            ->join('media', 'mediaables.media_id', '=', 'media.id')
            ->orderBy('mediaables.order_index')
            ->pluck('media.path')
            ->map(function ($path) {
                // Ensure the path is properly formatted for Filament
                // Remove 'public/' prefix if it exists since Filament handles this
                return str_starts_with($path, 'public/') ? substr($path, 7) : $path;
            })
            ->filter(function ($path) {
                // Only include files that actually exist
                return \Illuminate\Support\Facades\Storage::disk('public')->exists($path);
            })
            ->values()
            ->toArray();

        $data['images'] = $existingImages;

        return $data;
    }

    protected function afterSave(): void
    {
        $this->handleMediaUpload();
    }

    private function handleMediaUpload(): void
    {
        // Get only the images field to avoid RichEditor type conflicts
        $images = $this->form->getComponent('images')?->getState() ?? [];

        // Remove old media associations
        Mediaable::where('model_type', \App\Models\Country::class)
            ->where('model_id', $this->record->id)
            ->delete();

        if (!empty($images)) {
            foreach ($images as $index => $uploadedPath) {
                // Ensure consistent path format (add countries/images prefix if missing)
                $normalizedPath = str_starts_with($uploadedPath, 'countries/images/')
                    ? $uploadedPath
                    : 'countries/images/' . basename($uploadedPath);

                // Check if this is a new upload or existing file
                $existingMedia = Media::where('path', $normalizedPath)
                    ->orWhere('path', $uploadedPath)
                    ->first();

                if ($existingMedia) {
                    // Re-associate existing media
                    Mediaable::create([
                        'media_id' => $existingMedia->id,
                        'model_type' => \App\Models\Country::class,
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
                        'model_type' => \App\Models\Country::class,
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
                        'model_type' => \App\Models\Country::class,
                        'model_id' => $this->record->id,
                        'order_index' => $index,
                    ]);
                }
            }
        }
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
