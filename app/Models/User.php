<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    // ✅ حدد الحقول المسموح تعبئتها
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    // إذا كان عندك حقول أخرى في جدول users أضفها هنا
    // app/Models/User.php

    public function tasks()
    {
        return $this->hasMany(Task::class, 'assigned_to'); // 'assigned_to' هو العمود في جدول المهام
    }

}
