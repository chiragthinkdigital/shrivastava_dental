<?php

namespace App\Models;

use Database\Factories\ServiceFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

#[Fillable([
    'key',
    'title',
    'body',
    'page',
    'video_path',
    'comparison_images',
    'booking_url',
    'cta_apply',
    'cta_learn',
    'sort_order',
    'is_active',
])]
class Service extends Model
{
    /** @use HasFactory<ServiceFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'comparison_images' => 'array',
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    #[Scope]
    protected function active(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    #[Scope]
    protected function ordered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }

    protected function videoUrl(): Attribute
    {
        return Attribute::get(function (): ?string {
            $path = $this->video_path;

            if (blank($path)) {
                return null;
            }

            if (Str::startsWith($path, ['http://', 'https://', '/'])) {
                return $path;
            }

            return Storage::disk('public')->url($path);
        });
    }
}
