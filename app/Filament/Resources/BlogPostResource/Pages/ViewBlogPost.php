<?php

namespace App\Filament\Resources\BlogPostResource\Pages;

use App\Filament\Resources\BlogPostResource;
use App\Models\Mediaable;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewBlogPost extends ViewRecord
{
    protected static string $resource = BlogPostResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
        ];
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        $existingImages = Mediaable::where('mediaables.model_type', \App\Models\BlogPost::class)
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
}
