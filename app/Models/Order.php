<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    protected $fillable = [
        'user_id',
        'order_number',
        'status',
        'subtotal',
        'shipping_fee',
        'discount_total',
        'total',
        'currency',
        'shipping_name',
        'shipping_phone',
        'shipping_house_no',
        'shipping_commune',
        'shipping_district',
        'shipping_province',
        'shipping_postal_code',
        'shipping_country',
        'placed_at',
        'notes'
    ];

    protected function casts(): array
    {
        return [
            'subtotal' => 'decimal:2',
            'shipping_fee' => 'decimal:2',
            'discount_total' => 'decimal:2',
            'total' => 'decimal:2',
            'placed_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo {
        return $this->belongsTo(User::class);
    }

    public function orderItems(): HasMany {
        return $this->hasMany(OrderItem::class);
    }

    public function statusBadge(): string
    {
        return match ($this->status) {
            'paid' => 'info',
            'shipped' => 'primary',
            'completed' => 'success',
            'cancelled' => 'danger',
            default => 'warning',
        };
    }

    public const STATUSES = ['pending', 'paid', 'shipped', 'completed', 'cancelled'];

    private const TRANSITIONS= [
        'pending' => ['paid', 'cancelled'],
        'paid' => ['shipped', 'cancelled'],
        'shipped' => ['completed'],
        'completed' => [],
        'cancelled' => [],
    ];

    public function nextStatuses(): array
    {
        return self::TRANSITIONS[$this->status] ?? [];
    }

    public function canTransitionTo(string $status): bool
    {
        return in_array($status, $this->nextStatuses(), true);
    }

    public function shippingLines(): array
    {
        return array_filter([
            $this->shipping_house_no,
            $this->shipping_commune,
            $this->shipping_district,
            $this->shipping_province,
            $this->shipping_postal_code,
            $this->shipping_country
        ]);
    }
}
