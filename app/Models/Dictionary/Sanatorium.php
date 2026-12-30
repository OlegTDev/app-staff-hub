<?php

namespace App\Models\Dictionary;

use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Collection;

/**
 * @property int $id
 * @property string $name
 * @property string $city
 * @property string|null $address
 * @property string[] $infrastructure
 * @property string[] $services
 * @property string[] $medical_profiles
 * @property string|null $description
 * @property string|null $photo_thumbnail
 * @property int $sort_order
 * @property CarbonInterface $created_at
 * @property CarbonInterface $updated_at
 * @property-read Collection<SanatoriumPhoto> $photos
 */
#[Fillable(['name', 'city', 'address', 'infrastructure', 'services', 'medical_profiles', 'description', 'sort_order'])]
class Sanatorium extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'sanatoriums';

    protected $casts = [
        'infrastructure' => 'array',
        'services' => 'array',
        'medical_profiles' => 'array',
    ];

    public function photos(): HasMany
    {
        return $this->hasMany(SanatoriumPhoto::class, 'sanatorium_id');
    }

    /**
     * Отсортировать санатории по пользовательскому порядку.
     */
    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderByDesc('sort_order')->orderBy('id');
    }
}
