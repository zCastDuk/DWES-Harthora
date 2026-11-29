<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Query\Builder as QueryBuilder;

#[Fillable(['owner_id', 'agent_id', 'zone_id',
    'title', 'description', 'type',
    'price', 'bedrooms', 'bathrooms',
    'usable_area', 'built_area', 'address',
    'postal_code', 'status', 'is_exclusive',
    'portfolio_entry_date', 'published_at', ])]
class Property extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'usable_area' => 'decimal:2',
            'built_area' => 'decimal:2',
            'is_exclusive' => 'boolean',
            'portfolio_entry_date' => 'date',
            'published_at' => 'datetime',
        ];
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(Owner::class);
    }

    public function agent(): BelongsTo
    {
        return $this->belongsTo(Agent::class);
    }

    public function zone(): BelongsTo
    {
        return $this->belongsTo(Zone::class);
    }

    public function features(): BelongsToMany
    {
        return $this->belongsToMany(Feature::class)
            ->withPivot('detail', 'estimated_value')
            ->withTimestamps();
    }

    public function favoritedBy(): BelongsToMany
    {
        return $this->belongsToMany(Client::class, 'favorites')
            ->withPivot('note', 'price_drop_alert')
            ->withTimestamps();
    }

    public function visits(): HasMany
    {
        return $this->hasMany(Visit::class);
    }

    public function sales(): HasMany
    {
        return $this->hasMany(Sale::class);
    }

    /*
     * SCOPES DE PROPERTY
    */

    public function scopeVisibleFor(Builder $query, ?User $user): Builder
    {
        if($user?->canSeeExclusives()){
            return $query;
        }
        //Para invitados o clientes no premium
        return $query->where('published_at', '<=', now());
    }

    public function scopeInZone(builder $query, Zone $zone): Builder
    {
        return $query->where( 'zone_id', $zone->id);
    }

    public function scopePricebetween(Builder $query, $min, $max): Builder
    {
        return $query->whereBetween('price', [$min, $max]);
    }

    public function scopeWithFeatures(Builder $query, array $featureIds): Builder
    {
        return $query->whereHas('features',
                                        fn (Builder $query) => $query->whereIn('feature_id', $featureIds),
                                '>=',
                                        count($featureIds));
    }

    public function scopeFeatured(Builder $query,  int $limit = 4): Builder
    {
        return $query->withCount('favoritedBy')
            ->orderBy('favorited_by_count', 'desc')
            ->latest('published_at')
            ->take($limit);
    }

    public function scopeLatestPublished(Builder $query,  int $limit = 10): Builder
    {
        return $query->latest('published_at')->take($limit);
    }
}
