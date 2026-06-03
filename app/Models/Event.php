<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
   protected $fillable = [
    'title',
    'category',
    'category_label',
    'date',
    'time',
    'venue',
    'organizer',
    'capacity',
    'registered',
    'price',
    'status',
    'image',
];
    protected $casts = [
        'date'       => 'date',
        'capacity'   => 'integer',
        'registered' => 'integer',
        'price'      => 'decimal:2',
    ];

    public function getSlotsLeftAttribute(): int
    {
        return $this->capacity - $this->registered;
    }

    public function getIsFreeAttribute(): bool
    {
        return $this->price == 0;
    }

    public function getIsFullAttribute(): bool
    {
        return $this->registered >= $this->capacity;
    }

    public function getOccupancyPercentAttribute(): int
    {
        if ($this->capacity === 0) return 0;
        return (int) round(($this->registered / $this->capacity) * 100);
    }

    public function getCategoryLabelAttribute(): string
    {
        return match($this->category) {
            'tech'     => 'Tech & Innovation',
            'music'    => 'Music & Concerts',
            'arts'     => 'Arts & Culture',
            'food'     => 'Food & Drinks',
            'business' => 'Business & Networking',
            'wellness' => 'Health & Wellness',
            default    => ucfirst($this->category),
        };
    }

    public function scopeByCategory($query, string $category)
    {
        return $query->where('category', $category);
    }

    public function scopeOpen($query)
    {
        return $query->where('status', 'open');
    }

    public function scopeSearch($query, string $term)
    {
        return $query->where(function ($q) use ($term) {
            $q->where('title', 'like', "%{$term}%")
              ->orWhere('venue', 'like', "%{$term}%")
              ->orWhere('organizer', 'like', "%{$term}%")
              ->orWhere('category', 'like', "%{$term}%");
        });
    }
}