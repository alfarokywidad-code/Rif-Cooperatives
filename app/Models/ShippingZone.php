<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ShippingZone extends Model
{
    use HasFactory;

    // الحقول التي يسمح Laravel بإدخالها أو تعديلها جماعياً
    protected $fillable = [
        'name',
        'delivery_fee',
        'is_active',
    ];

    // تحديد أنواع البيانات عند قراءتها من قاعدة البيانات
    protected function casts(): array
    {
        return [
            'delivery_fee' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    // منطقة الشحن يمكن أن تضم عدة مستخدمين
    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    // منطقة الشحن يمكن أن ترتبط بعدة طلبات
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }
}

