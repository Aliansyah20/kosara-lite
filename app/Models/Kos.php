<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Kos extends Model
{
    protected $table = 'kos';

    protected $fillable = [
        'user_id', 'name', 'slug', 'description', 'address', 'city',
        'type', 'facilities', 'phone', 'thumbnail', 'is_active',
    ];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function rooms(): HasMany
    {
        return $this->hasMany(Room::class, 'kos_id');
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function availableRoomsCount(): int
    {
        return $this->rooms()->where('is_available', true)->count();
    }

    public function minPrice(): ?float
    {
        $val = $this->rooms()->min('price_monthly');

        return $val !== null ? (float) $val : null;
    }

    /** Facilities disimpan sebagai JSON string di DB; kembalikan array. */
    public function facilityList(): array
    {
        if (empty($this->facilities)) {
            return [];
        }
        $decoded = json_decode($this->facilities, true);
        if (is_array($decoded)) {
            return $decoded;
        }

        // fallback: pisahkan per koma
        return array_values(array_filter(array_map('trim', explode(',', $this->facilities))));
    }

    public function setSlugAttribute($value): void
    {
        $this->attributes['slug'] = $value ? Str::slug($value) : null;
    }
}
