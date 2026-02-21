<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TourTag extends Model
{
    public $timestamps = false;
    protected $table = 'tour_tag';
    protected $fillable = [
        'tour_id',
        'tag_id'
    ];
}
