<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Media extends Model
{
    protected $fillable = [
        'uuid',
        'model_type',
        'file_name',
        'disk',
        'path',
        'size',
        'mime_type',
        'collection_name',
        'order_index',
        'custom_properties',
        'generated_conversions'
    ];

    protected $casts = [
        'custom_properties' => 'array',
        'generated_conversions' => 'array',
        'size' => 'integer',
        'order_index' => 'integer',
    ];

    public function mediaables()
    {
        return $this->hasMany(Mediaable::class);
    }

    /**
     * Get all testimonials that have this media.
     */
    public function testimonials()
    {
        return $this->morphedByMany(Testmonial::class, 'model', 'mediaables')
            ->withPivot('order_index')
            ->orderBy('mediaables.order_index');
    }
}
