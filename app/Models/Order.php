<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'reference',
        'user_id',
        'cooperative_id',
        'shipping_zone_id',
        'promo_code_id',
        'recipient_name',
        'recipient_phone',
        'delivery_address',
        'is_gift',
        'gift_message',
        'subtotal',
        'discount',
        'delivery_fee',
        'total',
        'status',
        'notes',
        'delivered_at',
    ];

    protected function casts(): array
    {
        return [
            'is_gift' => 'boolean',
            'subtotal' => 'decimal:2',
            'discount' => 'decimal:2',
            'delivery_fee' => 'decimal:2',
            'total' => 'decimal:2',
            'delivered_at' => 'datetime',
        ];
    }

    /**
     * The customer who placed the order.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * The cooperative responsible for the order.
     */
    public function cooperative(): BelongsTo
    {
        return $this->belongsTo(Cooperative::class);
    }

    /**
     * The delivery zone of the order.
     */
    public function shippingZone(): BelongsTo
    {
        return $this->belongsTo(ShippingZone::class);
    }

    /**
     * The optional promo code used by the customer.
     */
    public function promoCode(): BelongsTo
    {
        return $this->belongsTo(PromoCode::class);
    }

    /**
     * The products or baskets included in the order.
     */
    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * Reviews related to this order.
     */
    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }
}
