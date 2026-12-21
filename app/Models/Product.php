<?php

namespace App\Models;

// استيراد الأدوات اللازمة
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    use HasFactory;

    // الحقول المسموح بتعبئتها
    protected $fillable = [
        'cooperative_id',
        'category_id',
        'name',
        'description',
        'price',
        'stock',
        'image',
        'is_active',
    ];

    // تحويل أنواع البيانات
    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'stock' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    // المنتج ينتمي إلى تعاونية واحدة
    public function cooperative(): BelongsTo
    {
        return $this->belongsTo(Cooperative::class);
    }

    // المنتج ينتمي إلى تصنيف واحد
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    // المنتج يمكن أن يحمل عدة وسوم
    public function labels(): BelongsToMany
    {
        return $this->belongsToMany(Label::class);
    }

    // المنتج يمكن أن يوجد في عدة سلال
    public function baskets(): BelongsToMany
    {
        return $this->belongsToMany(Basket::class)
                    ->withPivot('quantity');
    }

    // المنتج يمكن أن يظهر في عدة تفاصيل طلبات
    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    // المنتج يمكن أن يحصل على عدة تقييمات
    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }
}

