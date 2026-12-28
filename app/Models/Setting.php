<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    protected $fillable = ['group', 'key', 'value', 'type'];

    public static function get(string $key, mixed $default = null): mixed
    {
        $setting = Cache::rememberForever('setting.'.$key, fn () => static::query()->where('key', $key)->first());

        if ($setting === null) {
            return $default;
        }

        return match ($setting->type) {
            'boolean' => (bool) $setting->value,
            'integer' => (int) $setting->value,
            'json' => json_decode((string) $setting->value, true),
            default => $setting->value,
        };
    }

    public static function put(string $key, mixed $value, string $group = 'general', string $type = 'string'): self
    {
        $setting = static::query()->updateOrCreate(
            ['key' => $key],
            ['group' => $group, 'type' => $type, 'value' => is_array($value) ? json_encode($value) : (string) $value],
        );

        Cache::forget('setting.'.$key);

        return $setting;
    }
}
