<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Review extends Model
{
    use HasFactory;

    // الحقول التي يمكن إدخالها أو تعديلها جماعياً
    protected $fillable = [
        'user_id',
        'product_id',
        'basket_id',
        'order_id',
        'rating',
        'comment',
    ];

    // تحديد نوع البيانات
    protected function casts(): array
    {
        return [
            'rating' => 'integer',
        ];
    }

    // التقييم يعود إلى العميل الذي كتبه
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // التقييم قد يكون خاصاً بمنتج
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    // أو خاصاً بسلة هدايا
    public function basket(): BelongsTo
    {
        return $this->belongsTo(Basket::class);
    }

    // التقييم مرتبط بطلب تم شراؤه من خلاله
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }
}

