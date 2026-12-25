<?php

namespace App\Models;

use App\Models\Concerns\HasUniqueSlug;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Exhibition extends Model
{
    use HasFactory, HasUniqueSlug;

    public const STATUSES = ['draft', 'published'];

    public const TIME_STATUSES = ['upcoming', 'ongoing', 'completed'];

    protected $fillable = [
        'title',
        'slug',
        'theme',
        'description',
        'location',
        'start_date',
        'end_date',
        'poster',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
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
                    ->orWhere('theme', 'like', "%{$term}%")
                    ->orWhere('location', 'like', "%{$term}%")
                    ->orWhere('description', 'like', "%{$term}%");
            });
        });
    }

    public function scopeTimeStatus(Builder $query, ?string $status): Builder
    {
        $today = now()->toDateString();

        return match ($status) {
            'upcoming' => $query->whereDate('start_date', '>', $today),
            'ongoing' => $query->whereDate('start_date', '<=', $today)->whereDate('end_date', '>=', $today),
            'completed' => $query->whereDate('end_date', '<', $today),
            default => $query,
        };
    }

    public function isPublished(): bool
    {
        return $this->status === 'published';
    }

    /**
     * Time-based status label: Upcoming, Ongoing, or Completed.
     */
    public function timeStatus(): string
    {
        $today = now()->startOfDay();

        if ($this->start_date->greaterThan($today)) {
            return 'Upcoming';
        }

        if ($this->end_date->lessThan($today)) {
            return 'Completed';
        }

        return 'Ongoing';
    }

    public function timeStatusKey(): string
    {
        return strtolower($this->timeStatus());
    }

    public function dateRangeLabel(): string
    {
        if ($this->start_date->isSameDay($this->end_date)) {
            return $this->start_date->translatedFormat('d F Y');
        }

        if ($this->start_date->isSameMonth($this->end_date)) {
            return $this->start_date->translatedFormat('d').' – '.$this->end_date->translatedFormat('d F Y');
        }

        return $this->start_date->translatedFormat('d M Y').' – '.$this->end_date->translatedFormat('d M Y');
    }
}
