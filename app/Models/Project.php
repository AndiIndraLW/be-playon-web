<?php

namespace App\Models;

use Database\Factories\ProjectFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Project extends Model
{
    /** @use HasFactory<ProjectFactory> */
    use HasFactory;

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'tag' => 'array',
            'gallery' => 'array',
            'year' => 'integer',
            'is_highlight' => 'boolean',
            'highlighted_at' => 'datetime',
            'is_featured' => 'boolean',
            'featured_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (Project $project) {
            if ($project->is_highlight) {
                if (! $project->highlighted_at || ($project->isDirty('is_highlight') && $project->getOriginal('is_highlight') === false)) {
                    $project->highlighted_at = now();
                }
            } else {
                $project->highlighted_at = null;
            }

            if ($project->is_featured) {
                if (! $project->featured_at || ($project->isDirty('is_featured') && $project->getOriginal('is_featured') === false)) {
                    $project->featured_at = now();
                }
            } else {
                $project->featured_at = null;
            }
        });

        static::saved(function (Project $project) {
            if ($project->is_highlight) {
                $highlighted = static::where('is_highlight', true)
                    ->orderBy('highlighted_at', 'asc')
                    ->orderBy('id', 'asc')
                    ->get();

                if ($highlighted->count() > 6) {
                    $excessCount = $highlighted->count() - 6;
                    $toDeactivate = $highlighted->take($excessCount);

                    foreach ($toDeactivate as $oldest) {
                        $oldest->updateQuietly([
                            'is_highlight' => false,
                            'highlighted_at' => null,
                        ]);
                    }
                }
            }

            if ($project->is_featured) {
                static::where('is_featured', true)
                    ->where('id', '!=', $project->id)
                    ->update([
                        'is_featured' => false,
                        'featured_at' => null,
                    ]);
            }
        });
    }

    /**
     * @return BelongsToMany<Tag, $this>
     */
    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->withTimestamps();
    }

    /**
     * Keep the legacy JSON `tag` column in sync with attached Tag models.
     */
    public function syncLegacyTagColumn(): void
    {
        $this->updateQuietly([
            'tag' => $this->tags()->pluck('name')->values()->all(),
        ]);
    }

    /**
     * Scope a query to only include highlighted projects ordered by newest highlight.
     */
    public function scopeHighlighted(Builder $query): Builder
    {
        return $query->where('is_highlight', true)->orderBy('highlighted_at', 'desc');
    }

    /**
     * Scope a query to only include featured projects ordered by newest featured.
     */
    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('is_featured', true)->orderBy('featured_at', 'desc')->orderBy('id', 'desc');
    }
}
