<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/**
 * @property int $id
 * @property string $status
 * @property \Illuminate\Support\Collection<int, ProjectTranslation> $translations
 * @method static \Illuminate\Database\Eloquent\Builder<static> query()
 */

class Project extends Model
{
    protected $fillable = [
        'featured_image',
        'project_url',
        'github_url',
        'figma_url',
        'status',
        'is_featured',
        'sort_order',
        'technologies',
    ];

    protected function casts(): array
    {
        return [
            'is_featured' => 'boolean',
            'sort_order' => 'integer',
            'technologies' => 'array',
        ];
    }

    public function translations(): HasMany
    {
        return $this->hasMany(ProjectTranslation::class);
    }

    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(
            ProjectCategory::class,
            'project_category_project',
            'project_id',
            'project_category_id'
        )->withTimestamps();
    }
}