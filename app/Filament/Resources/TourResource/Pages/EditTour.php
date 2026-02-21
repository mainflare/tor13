<?php

namespace App\Filament\Resources\TourResource\Pages;

use App\Filament\Resources\TourResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use App\Models\Media;
use App\Models\Mediaable;
class EditTour extends EditRecord
{
    protected static string $resource = TourResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make(),
            Actions\DeleteAction::make(),
        ];
    }

    protected function afterSave(): void
    {
        $this->handleMediaUpload();
        $this->redirect(url()->previous());
    }

    private function handleMediaUpload(): void
    {
        // Get only the images field to avoid RichEditor type conflicts
        $images = $this->form->getComponent('images')?->getState() ?? [];
        Mediaable::where('model_type', \App\Models\Tour::class)
            ->where('model_id', $this->record->id)
            ->delete();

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