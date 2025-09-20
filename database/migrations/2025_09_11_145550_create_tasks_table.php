<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
    Schema::create('tasks', function (Blueprint $table) {
        $table->id(); // مفتاح أساسي auto increment
        $table->string('title'); // عنوان المهمة
        $table->text('description')->nullable(); // وصف مفصّل (اختياري)
        $table->enum('status', ['todo','in_progress','done'])->default('todo'); // حالة المهمة
        $table->enum('priority', ['low','medium','high'])->default('medium'); // أولوية
        $table->foreignId('assigned_to')->nullable()->constrained('users')->nullOnDelete();
        // معرّف المستخدم المسؤول - مرتبط بجدول users (يمكن أن يكون null)
        $table->date('due_date')->nullable(); // تاريخ الاستحقاق (اختياري)
        $table->timestamps(); // created_at, updated_at
        // $table->softDeletes(); // فكّر في تفعيل soft deletes لو تريد حفظ السجل بعد الحذف
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};
