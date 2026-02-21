<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Config extends Model
{
    protected $fillable = ['locale', 'name', 'direction', 'flag'];

    public static function getSupportedLocales()
    {
        return static::all()->mapWithKeys(function ($config) {
            return [
                $config->locale => [
                    'name' => $config->name,
                    'dir' => $config->direction,
                    'flag' => $config->flag,
                ]
            ];
        })->toArray();
    }
}
