<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    protected $fillable = ['key', 'value', 'group', 'label', 'type'];

    public static function get(string $key, string $default = ''): string
    {
        $setting = static::where('key', $key)->first();
        return $setting ? (string) $setting->value : $default;
    }

    public static function setMany(array $data): void
    {
        foreach ($data as $key => $value) {
            static::where('key', $key)->update(['value' => $value]);
        }
    }
}