<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Builder;

#[Fillable(['client_id', 'property_id', 'agent_id', 'date', 'time_slot', 'status'])]

class Visit extends Model
{
    use HasFactory;

    /*
    * Franjas horarias para formulario de visitas
    */
    public const TIME_SLOTS = [
        '09:00:00' => '09:00 – 10:00',
        '10:00:00' => '10:00 – 11:00',
        '11:00:00' => '11:00 – 12:00',
        '12:00:00' => '12:00 – 13:00',
        '13:00:00' => '13:00 – 14:00',
        '14:00:00' => '14:00 – 15:00',
        '15:00:00' => '15:00 – 16:00',
        '16:00:00' => '16:00 – 17:00',
        '17:00:00' => '17:00 – 18:00',
        '18:00:00' => '18:00 – 19:00',
    ];
    protected function casts(): array
    {
        return [
            'date' => 'date',
        ];
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class);
    }

    public function agent(): BelongsTo
    {
        return $this->belongsTo(Agent::class);
    }

    /*
     * SCOPES DE VISITS
     */

    public function scopeExpired(Builder $query): Builder
    {
        return $query->whereIn('status', ['pending', 'confirmed'])
            ->where(function ($query) {
                $query->whereDate('date', '<', today())
                    ->orWhereDate('date', today())->where('time_slot', '<=', now()->subHour()->format('H:i:s'));
            });
    }

    public function scopePending(Builder $query): Builder
    {
        return $query->where('status', 'pending');
    }

    public function scopeUpcoming(Builder $query): Builder
    {
        return $query->where(function ($query) {
            $query->whereIn('status', ['confirmed', 'pending'])
                  ->whereDate('date', '>=', today());
            })->orderby('date')
            ->orderby('time_slot');
    }

    public function scopePast(Builder $query): Builder
    {
        return $query->where(function ($query) {
            $query->whereDate('date', '<', today());
        })->orderBy('date', 'desc')
            ->orderby('time_slot', 'desc');
    }

}
