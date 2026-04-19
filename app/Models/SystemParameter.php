<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SystemParameter extends Model
{
    protected $fillable = [
        'key',
        'value',
        'group',
        'description',
        'type',
    ];

    public static function getValue(string $key, mixed $default = null): mixed
    {
        $param = static::where('key', $key)->first();

        if (!$param) {
            return $default;
        }

        return match ($param->type) {
            'integer' => (int) $param->value,
            'boolean' => filter_var($param->value, FILTER_VALIDATE_BOOLEAN),
            'json' => json_decode($param->value, true),
            default => $param->value,
        };
    }

    public static function setValue(string $key, mixed $value, string $group = 'general', ?string $description = null, string $type = 'string'): static
    {
        $storeValue = is_array($value) ? json_encode($value) : (string) $value;

        return static::updateOrCreate(
            ['key' => $key],
            [
                'value' => $storeValue,
                'group' => $group,
                'description' => $description,
                'type' => is_array($value) ? 'json' : $type,
            ]
        );
    }
}
