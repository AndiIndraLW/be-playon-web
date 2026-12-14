<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $guarded = [];

    protected static function booted(): void
    {
        static::saving(function (Service $service): void {
            if (is_array($service->gallery)) {
                $service->gallery = array_values(array_filter(
                    $service->gallery,
                    static fn ($item): bool => is_string($item) && trim($item) !== '',
                ));
            }
        });
    }

    protected function casts(): array
    {
        return [
            'gallery' => 'array',
            'capabilities' => 'array',
        ];
    }
}
