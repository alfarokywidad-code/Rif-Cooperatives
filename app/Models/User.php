<?php

namespace App\Models;

// استيراد الأدوات اللازمة
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    // الحقول التي يسمح Laravel بإضافتها أو تعديلها جماعياً
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'phone',
        'photo',
        'address',
        'is_approved',
        'shipping_zone_id',
    ];

    // الحقول التي لا تظهر عند تحويل المستخدم إلى JSON
    protected $hidden = [
        'password',
        'remember_token',
    ];

    // تحديد أنواع البيانات
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_approved' => 'boolean',
        ];
    }

    // المستخدم لديه تعاونية واحدة
    public function cooperative(): HasOne
    {
        return $this->hasOne(Cooperative::class);
    }

    // المستخدم ينتمي إلى منطقة شحن واحدة
    public function shippingZone(): BelongsTo
    {
        return $this->belongsTo(ShippingZone::class);
    }
    // المستخدم يمكنه إنشاء عدة طلبات
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    // المستخدم يمكنه كتابة عدة تقييمات
    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }
}

