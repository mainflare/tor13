<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mediaable extends Model
{
    protected $fillable = [
        'media_id',
        'model_type',
        'model_id',
        'order_index'
    ];

    protected $casts = [
        'media_id' => 'integer',
        'model_id' => 'integer',
        'order_index' => 'integer',
    ];

    public function media()
    {
        return $this->belongsTo(Media::class);
    }

    public function model()
    {
        return $this->morphTo();
    }
}
