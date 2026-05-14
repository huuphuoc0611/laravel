<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    /** * Các Trait hỗ trợ: 
     * - HasApiTokens: Dùng cho chức năng API (Sanctum)
     * - HasFactory: Dùng để tạo dữ liệu mẫu (Seeder/Factory)
     * - Notifiable: Dùng để gửi thông báo (Email, SMS...)
     */
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * Các trường có thể điền dữ liệu hàng loạt (Mass Assignment).
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'is_admin',
    ];

    /**
     * Các trường sẽ bị ẩn khi xuất dữ liệu ra JSON (đảm bảo bảo mật).
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Chuyển đổi kiểu dữ liệu (Casting).
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Kiểm tra xem user có phải là admin không.
     */
    public function isAdmin()
    {
        return $this->is_admin;
    }

    /**
     * Quan hệ: Một User có nhiều Đơn hàng (Orders).
     * Lưu ý: Hãy đảm bảo bạn đã tạo Model Order.php
     */
    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}