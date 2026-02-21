<?php

namespace App\Filament\Resources\Countries\Pages;

use App\Filament\Resources\Countries\CountryResource;
use App\Models\Media;
use App\Models\Mediaable;
use Filament\Resources\Pages\CreateRecord;

class CreateCountry extends CreateRecord
{
    protected static string $resource = CountryResource::class;

    protected function afterCreate(): void
    {
        $this->handleMediaUpload();
    }

    private function handleMediaUpload(): void
    {
        $data = $this->form->getState();

        if (!empty($data['images'])) {
            foreach ($data['images'] as $index => $uploadedPath) {
                $fullPath = storage_path('app/public/' . $uploadedPath);

                $media = Media::create([
                    'uuid' => \Illuminate\Support\Str::uuid(),
                    'model_type' => \App\Models\Country::class,
                    'file_name' => basename($uploadedPath),
                    'disk' => 'public',
                    'path' => $uploadedPath,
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
