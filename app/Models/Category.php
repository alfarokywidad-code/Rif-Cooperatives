<?php

namespace App\Models;

// استيراد الأدوات اللازمة
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    use HasFactory;

    // الحقول التي يمكن تعبئتها
    protected $fillable = [
        'name',
    ];

    // التصنيف يمكن أن يحتوي على عدة منتجات
    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }
}

