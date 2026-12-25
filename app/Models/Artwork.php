<?php

namespace App\Models;

use App\Models\Concerns\HasUniqueSlug;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Artwork extends Model
{
    use HasFactory, HasUniqueSlug;

    public const CATEGORIES = [
        'Seni Lukis',
        'Seni Patung',
        'Fotografi',
        'Seni Grafis',
        'Seni Kriya',
        'Seni Digital',
        'Seni Tari',
        'Seni Musik',
    ];

    public const STATUSES = ['draft', 'published'];

    protected $fillable = [
        'title',
        'slug',
        'creator',
        'category',
        'year',
        'description',
        'image',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'year' => 'integer',
        ];
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 'published');
    }

    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        return $query->when(filled($term), function (Builder $query) use ($term): void {
            $query->where(function (Builder $query) use ($term): void {
                $query->where('title', 'like', "%{$term}%")
                    ->orWhere('creator', 'like', "%{$term}%")
                    ->orWhere('description', 'like', "%{$term}%");
            });
        });
    }

    public function scopeCategory(Builder $query, ?string $category): Builder
    {
        return $query->when(filled($category), fn (Builder $query) => $query->where('category', $category));
    }

    public function isPublished(): bool
    {
        return $this->status === 'published';
    }

    public function categorySlug(): string
    {
        return str($this->category)->slug()->toString();
    }
}
