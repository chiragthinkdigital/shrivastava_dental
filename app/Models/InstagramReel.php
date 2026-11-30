<?php

namespace App\Models;

use Database\Factories\InstagramReelFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

#[Fillable([
    'url',
    'thumbnail_path',
    'thumbnail_width',
    'thumbnail_height',
    'alt_text',
    'sort_order',
    'is_active',
])]
class InstagramReel extends Model
{
    /** @use HasFactory<InstagramReelFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'thumbnail_width' => 'integer',
            'thumbnail_height' => 'integer',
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

    protected function thumbnailUrl(): Attribute
    {
        return Attribute::get(function (): string {
            $path = (string) $this->thumbnail_path;

            if (Str::startsWith($path, ['http://', 'https://', '/'])) {
                return $path;
            }

            return Storage::disk('public')->url($path);
        });
    }
}
