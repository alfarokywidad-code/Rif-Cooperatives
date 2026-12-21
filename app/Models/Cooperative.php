<?php
namespace App\Models;

// استيراد الأدوات اللازمة
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Cooperative extends Model
{
    use HasFactory;

    // الحقول التي يمكن تعبئتها
    protected $fillable = [
        'user_id',
        'name',
        'village',
        'story',
        'founded_year',
        'members_count',
        'women_led',
        'logo',
        'cover_photo',
        'is_featured',
    ];

    // تحويل أنواع البيانات
    protected function casts(): array
    {
        return [
            'founded_year' => 'integer',
            'members_count' => 'integer',
            'women_led' => 'boolean',
            'is_featured' => 'boolean',
        ];
    }

    // التعاونية تنتمي إلى مستخدم واحد
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // التعاونية لديها عدة منتجات
    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    // التعاونية لديها عدة سلال هدايا
    public function baskets(): HasMany
    {
        return $this->hasMany(Basket::class);
    }

    // التعاونية لديها عدة طلبات
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }
}

