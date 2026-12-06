<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Contract extends Model
{
    protected $fillable = [
        'user_id', 'room_id', 'renter_name', 'renter_phone', 'renter_email',
        'start_date', 'end_date', 'duration_months', 'total_price', 'status', 'notes',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'total_price' => 'decimal:2',
            'duration_months' => 'integer',
        ];
    }

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class, 'room_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class, 'contract_id');
    }

    public function verifiedPaid(): float
    {
        return (float) $this->payments()->where('status', 'verified')->sum('amount');
    }

    public function remaining(): float
    {
        return max(0, (float) $this->total_price - $this->verifiedPaid());
    }
}
