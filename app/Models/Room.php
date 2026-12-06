<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Room extends Model
{
    protected $fillable = ['kos_id', 'room_number', 'size', 'price_monthly', 'is_available', 'facilities'];

    protected function casts(): array
    {
        return [
            'price_monthly' => 'decimal:2',
            'is_available' => 'boolean',
        ];
    }

    public function kos(): BelongsTo
    {
        return $this->belongsTo(Kos::class, 'kos_id');
    }

    public function contracts(): HasMany
    {
        return $this->hasMany(Contract::class, 'room_id');
    }

    public function facilityList(): array
    {
        if (empty($this->facilities)) {
            return [];
        }
        $decoded = json_decode($this->facilities, true);
        if (is_array($decoded)) {
            return $decoded;
        }

        return array_values(array_filter(array_map('trim', explode(',', $this->facilities))));
    }
}
