<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderItem extends Model
{
    use HasFactory;

    // الحقول التي يمكن إدخالها أو تعديلها جماعياً
    protected $fillable = [
        'order_id',
        'product_id',
        'basket_id',
        'item_name',
        'unit_price',
        'quantity',
        'stock_snapshot',
    ];

    // تحويل البيانات إلى أنواع مناسبة
    protected function casts(): array
    {
        return [
            'unit_price' => 'decimal:2',
            'quantity' => 'integer',
            'stock_snapshot' => 'array',
        ];
    }

    // كل سطر ينتمي إلى طلب واحد
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    // السطر قد يمثل منتجاً واحداً
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    // أو قد يمثل سلة هدايا واحدة
    public function basket(): BelongsTo
    {
        return $this->belongsTo(Basket::class);
    }
}