<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;

/**
 * Global key/value setting. The JSON `value` is decoded into a native
 * type based on the `type` column.
 */
#[Fillable(['key', 'value', 'group', 'type', 'is_public'])]
class Setting extends Model
{
    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'value' => 'array',
            'is_public' => 'boolean',
        ];
    }

    /**
     * The typed value (decoded from JSON).
     */
    public function typedValue(): mixed
    {
        $value = $this->value;

        return match ($this->type) {
            'integer' => (int) $this->decodeScalar($value),
            'boolean' => (bool) $this->decodeScalar($value),
            'json' => $value,
            default => $this->decodeScalar($value),
        };
    }

    /**
     * JSON columns decoded by the array cast may wrap a scalar in a
     * single-element list; unwrap it to the scalar.
     */
    protected function decodeScalar(mixed $value): mixed
    {
        return is_array($value) ? Arr::first($value) : $value;
    }

    /**
     * Cached fetch of a public setting by key.
     */
    public static function getPublic(string $key): mixed
    {
        return cache()->rememberForever("setting.public.{$key}", function () use ($key) {
            $setting = static::query()->where('key', $key)->where('is_public', true)->first();

            return $setting?->typedValue();
        });
    }
}
