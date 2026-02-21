<?php

namespace App\Filament\Resources\BlogCategoryResource\Pages;

use App\Filament\Resources\BlogCategoryResource;
use App\Models\Media;
use App\Models\Mediaable;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditBlogCategory extends EditRecord
{
    protected static string $resource = BlogCategoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make(),
            Actions\DeleteAction::make(),
        ];
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        $existingImages = Mediaable::where('mediaables.model_type', \App\Models\BlogCategory::class)
            ->where('mediaables.model_id', $this->record->id)
            ->join('media', 'mediaables.media_id', '=', 'media.id')
            ->orderBy('mediaables.order_index')
            ->pluck('media.path')
            ->map(function ($path) {
                return str_starts_with($path, 'public/') ? substr($path, 7) : $path;
            })
            ->filter(function ($path) {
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
        $images = $this->form->getComponent('images')?->getState() ?? [];

        Mediaable::where('model_type', \App\Models\BlogCategory::class)
            ->where('model_id', $this->record->id)
            ->delete();

        if (!empty($images)) {
            foreach ($images as $index => $uploadedPath) {
                $normalizedPath = str_starts_with($uploadedPath, 'blog/categories/images/')
                    ? $uploadedPath
                    : 'blog/categories/images/' . basename($uploadedPath);

                $existingMedia = Media::where('path', $normalizedPath)
                    ->orWhere('path', $uploadedPath)
                    ->first();

                if ($existingMedia) {
                    Mediaable::create([
                        'media_id' => $existingMedia->id,
                        'model_type' => \App\Models\BlogCategory::class,
                        'model_id' => $this->record->id,
                        'order_index' => $index,
                    ]);
                } else {
                    $actualPath = \Illuminate\Support\Facades\Storage::disk('public')->exists($uploadedPath)
                        ? $uploadedPath
                        : $normalizedPath;

                    $fullPath = storage_path('app/public/' . $actualPath);

                    $media = Media::create([
                        'uuid' => \Illuminate\Support\Str::uuid(),
                        'model_type' => \App\Models\BlogCategory::class,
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
                        'model_type' => \App\Models\BlogCategory::class,
                        'model_id' => $this->record->id,
                        'order_index' => $index,
                    ]);
                }
            }
        }
    }
}
