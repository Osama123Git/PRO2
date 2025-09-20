<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use HasFactory;

    // كل الحقول اللي تريد تخزينها
    protected $fillable = [
        'title',
        'description',
        'status',
        'priority',
        'assigned_to',
        'due_date',
    ];

    // علاقة بالمستخدم المسؤول (اختياري)
    public function assignee()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }
}













