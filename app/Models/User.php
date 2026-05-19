<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    use HasFactory;

    // الحقول المسموح بتعبئتها
    protected $fillable = [
        'username',
        'password',
        'role', // admin أو assistant
    ];

    // إخفاء كلمة السر عند عرض البيانات
    protected $hidden = [
        'password',
    ];

    // وظيفة للتحقق من الصلاحيات
    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function isAssistant()
    {
        return $this->role === 'assistant';
    }
}