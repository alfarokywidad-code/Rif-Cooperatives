<?php

namespace App\Models;

// استيراد الأدوات اللازمة
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Basket extends Model
{
    use HasFactory;

    // الحقول المسموح بتعبئتها
    protected $fillable = [
        'cooperative_id',
        'name',
        'description',
        'price',
        'image',
        'is_active',
    ];

    // تحويل أنواع البيانات
    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    // السلة تنتمي إلى تعاونية واحدة
    public function cooperative(): BelongsTo
    {
        return $this->belongsTo(Cooperative::class);
    }

    // السلة تحتوي على عدة منتجات
    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class)
                    ->withPivot('quantity');
    }

    // السلة يمكن أن تظهر في عدة تفاصيل طلبات
    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    // السلة يمكن أن تحصل على عدة تقييمات
    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }
}

