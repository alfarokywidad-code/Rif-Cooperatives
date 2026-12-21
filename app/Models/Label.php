<?php

namespace App\Models;

// استيراد الأدوات اللازمة
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Label extends Model
{
    use HasFactory;

    // الحقول التي يمكن تعبئتها
    protected $fillable = [
        'name',
    ];

    // الوسم يمكن أن يرتبط بعدة منتجات
    // والمنتج يمكن أن يحمل عدة وسوم
    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class);
    }
}

