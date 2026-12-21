<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    use HasFactory;

    // الحقول التي يمكن إدخالها أو تعديلها جماعياً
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
    ];

    // تحويل البيانات إلى أنواع مناسبة عند قراءتها
    protected function casts(): array
    {
        return [
            'is_gift' => 'boolean',
            'subtotal' => 'decimal:2',
            'discount' => 'decimal:2',
            'delivery_fee' => 'decimal:2',
            'total' => 'decimal:2',
        ];
    }

    // الطلب يعود إلى مستخدم واحد
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // الطلب مرتبط بتعاونية واحدة
    public function cooperative(): BelongsTo
    {
        return $this->belongsTo(Cooperative::class);
    }

    // الطلب مرتبط بمنطقة توصيل واحدة
    public function shippingZone(): BelongsTo
    {
        return $this->belongsTo(ShippingZone::class);
    }

    // الطلب قد يستعمل رمز تخفيض واحداً أو لا يستعمل أي رمز
    public function promoCode(): BelongsTo
    {
        return $this->belongsTo(PromoCode::class);
    }

    // الطلب يحتوي على عدة أسطر من المنتجات أو السلال
    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    // الطلب يمكن أن تكون مرتبطة به عدة تقييمات
    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }
}

