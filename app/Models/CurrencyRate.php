<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CurrencyRate extends Model
{
    protected $fillable = [
        'code',
        'rate_to_usd',
        'source',
        'fetched_at'
    ];
}
