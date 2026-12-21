<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PromoCode extends Model
{
    use HasFactory;

    // الحقول التي يمكن إدخالها أو تعديلها
    protected $fillable = [
        'code',
        'discount_type',
        'discount_value',
        'min_total',
        'expires_at',
        'usage_limit',
        'used_count',
        'is_active',
    ];

    // تحويل الحقول إلى أنواع البيانات المناسبة
    protected function casts(): array
    {
        return [
            'discount_value' => 'decimal:2',
            'min_total' => 'decimal:2',
            'expires_at' => 'datetime',
            'usage_limit' => 'integer',
            'used_count' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    // رمز التخفيض الواحد يمكن أن يستعمل في عدة طلبات
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }
}

