<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>تعديل المهمة</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Tahoma', sans-serif;
            background: linear-gradient(135deg, #6CC1FF, #3A8DFF);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            color: #333;
            direction: rtl;
        }

        .form-container {
            background-color: rgba(255,255,255,0.95);
            padding: 35px 30px;
            border-radius: 20px;
            box-shadow: 0 12px 35px rgba(0,0,0,0.25);
            width: 420px;
            animation: fadeIn 1s ease;
        }

        h1 {
            text-align: center;
            margin-bottom: 25px;
            color: #3A8DFF;
            font-size: 28px;
            font-weight: bold;
            text-shadow: 1px 1px 4px rgba(0,0,0,0.2);
        }

        label {
            display: block;
            margin-top: 15px;
            font-weight: bold;
            color: #333;
        }

        input, textarea, select {
            width: 100%;
            padding: 12px;
            margin-top: 6px;
            border-radius: 10px;
            border: 1px solid #ccc;
            font-size: 15px;
            box-sizing: border-box;
            transition: border-color 0.3s, box-shadow 0.3s;
            background-color: #fff;
        }

        input:focus, textarea:focus, select:focus {
            border-color: #3A8DFF;
            box-shadow: 0 0 8px rgba(58, 141, 255, 0.4);
            outline: none;
        }

        textarea {
            resize: vertical;
            height: 80px;
        }

        button {
            margin-top: 25px;
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #4CAF50, #45a049);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 17px;
            font-weight: bold;
            cursor: pointer;
            transition: transform 0.2s, opacity 0.2s, box-shadow 0.3s;
        }

        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 14px rgba(0,0,0,0.25);
        }

        a.back-link, a.add-user-link {
            display: block;
            margin-top: 12px;
            text-decoration: none;
            color: #2196F3;
            font-weight: bold;
            transition: color 0.3s;
        }

        a.back-link:hover, a.add-user-link:hover {
            text-decoration: underline;
            color: #0d6efd;
        }

        .add-user-link {
            font-size: 14px;
        }

        @keyframes fadeIn {
            from {opacity: 0; transform: translateY(20px);}
            to {opacity: 1; transform: translateY(0);}
        }
    </style>
</head>
<body>

<div class="form-container">
    <h1>✏️ تعديل المهمة</h1>

    <form action="{{ route('tasks.update', $task->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label>📌 العنوان:</label>
        <input type="text" name="title" value="{{ old('title', $task->title) }}" required>

        <label>📝 الوصف:</label>
        <textarea name="description">{{ old('description', $task->description) }}</textarea>

        <label>📊 الحالة:</label>
        <select name="status" required>
            <option value="todo" {{ old('status', $task->status) == 'todo' ? 'selected' : '' }}>To Do</option>
            <option value="in_progress" {{ old('status', $task->status) == 'in_progress' ? 'selected' : '' }}>In Progress</option>
            <option value="done" {{ old('status', $task->status) == 'done' ? 'selected' : '' }}>Done</option>
        </select>

        <label>⚡ الأولوية:</label>
        <select name="priority">
            <option value="" {{ old('priority', $task->priority) == '' ? 'selected' : '' }}>عادية</option>
            <option value="low" {{ old('priority', $task->priority) == 'low' ? 'selected' : '' }}>منخفضة</option>
            <option value="medium" {{ old('priority', $task->priority) == 'medium' ? 'selected' : '' }}>متوسطة</option>
            <option value="high" {{ old('priority', $task->priority) == 'high' ? 'selected' : '' }}>عالية</option>
        </select>

        <label>👤 المسؤول:</label>
        <select name="assigned_to">
            <option value="">غير محدد</option>
            @foreach($users as $user)
                <option value="{{ $user->id }}" {{ old('assigned_to', $task->assigned_to) == $user->id ? 'selected' : '' }}>{{ $user->name }}</option>
            @endforeach
        </select>
        <a class="add-user-link" href="{{ route('users.create') }}">➕ إضافة مسؤول جديد</a>

        <label>📅 تاريخ التسليم:</label>
        <input type="date" name="due_date" value="{{ old('due_date', $task->due_date) }}">

        <button type="submit">💾 تحديث المهمة</button>
    </form>

    <a class="back-link" href="{{ route('tasks.index') }}">⬅ الرجوع لقائمة المهام</a>
</div>

</body>
</html>
