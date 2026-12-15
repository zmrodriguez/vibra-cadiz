<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Event extends Model
{
    protected $fillable = [
        'category_id', 'user_id', 'title', 'description',
        'event_date', 'municipality', 'venue', 'price',
        'capacity', 'image_path', 'is_external', 'external_url'
    ];

    protected $casts = [
        'event_date' => 'datetime',
        'is_external' => 'boolean',
        'price' => 'decimal:2',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
    public function tickets()
    {
        return $this->hasMany(Ticket::class);
    }

    public function getAvailableSeatsAttribute(): int
    {
        $sold = $this->tickets()->where('status', 'confirmed')->sum('quantity');
        return max(0, $this->capacity - $sold);
    }
}