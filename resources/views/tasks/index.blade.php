<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>قائمة المهام</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Tahoma', sans-serif;
            background: linear-gradient(135deg, #283E51, #485563);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: flex-start;
            padding: 40px 20px;
            color: #333;
        }

        h1 {
            font-size: 42px;
            margin-bottom: 30px;
            color: white;
            text-align: center;
            text-shadow: 2px 2px 8px rgba(0,0,0,0.6);
            letter-spacing: 2px;
        }

        .table-container {
            width: 95%;
            max-width: 1150px;
            background: white;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 12px 35px rgba(0,0,0,0.35);
            margin-bottom: 35px;
            animation: fadeIn 1s ease;
        }

        .table-container h2 {
            font-size: 24px;
            margin-bottom: 20px;
            text-align: center;
            color: #3A8DFF;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            border-radius: 12px;
            overflow: hidden;
        }

        th, td {
            padding: 14px;
            text-align: center;
        }

        th {
            background: linear-gradient(135deg, #4CAF50, #2E7D32);
            color: white;
            font-size: 16px;
        }

        tr:nth-child(even) { background-color: #f9f9f9; }
        tr:hover { background-color: #e8f5e9; }

        .buttons {
            display: flex;
            justify-content: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        a.button, button.button {
            padding: 8px 14px;
            border-radius: 10px;
            text-decoration: none;
            font-weight: bold;
            border: none;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 14px;
        }

        a.add-task {
            display: inline-block;
            margin-bottom: 15px;
            padding: 12px 20px;
            background: linear-gradient(135deg, #4CAF50, #2E7D32);
            color: white;
            border-radius: 10px;
            font-size: 15px;
            font-weight: bold;
        }

        a.add-task:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.25);
        }

        a.button.edit {
            background: linear-gradient(135deg, #2196F3, #1565C0);
            color: white;
        }

        a.button.show {
            background: linear-gradient(135deg, #FF9800, #E65100);
            color: white;
        }

        button.button.delete {
            background: linear-gradient(135deg, #f44336, #B71C1C);
            color: white;
        }

        a.button.home {
            background: linear-gradient(135deg, #607D8B, #455A64);
            color: white;
            text-align: center;
            display: inline-block;
            padding: 12px 24px;
            border-radius: 12px;
            font-weight: bold;
            font-size: 16px;
        }

        a.button.users-list {
            background: linear-gradient(135deg, #4CAF50, #2E7D32);
            color: white;
            text-align: center;
            display: inline-block;
            padding: 12px 24px;
            border-radius: 12px;
            font-weight: bold;
            font-size: 16px;
        }

        a.button:hover, button.button:hover {
            transform: scale(1.05);
            opacity: 0.9;
        }

        /* حاوية الأزرار في الأسفل */
        .bottom-buttons {
            display: flex;
            gap: 10px;
            justify-content: center;
            margin-top: 15px;
        }

        @keyframes fadeIn {
            from {opacity: 0; transform: translateY(20px);}
            to {opacity: 1; transform: translateY(0);}
        }
    </style>
</head>
<body>

    <h1>✅ قائمة المهام</h1>

    <div class="table-container">
        <a class="add-task" href="{{ route('tasks.create') }}">➕ إضافة مهمة جديدة</a>

        <table>
            <thead>
                <tr>
                    <th>المعرف</th>
                    <th>العنوان</th>
                    <th>الوصف</th>
                    <th>الحالة</th>
                    <th>الأولوية</th>
                    <th>المسؤول</th>
                    <th>تاريخ التسليم</th>
                    <th>الإجراءات</th>
                </tr>
            </thead>
            <tbody>
                @forelse($tasks as $task)
                <tr>
                    <td>{{ $task->id }}</td>
                    <td>{{ $task->title }}</td>
                    <td>{{ $task->description ?? '-' }}</td>
                    <td>{{ $task->status }}</td>
                    <td>{{ $task->priority ?? '-' }}</td>
                    <td>{{ $task->assignee->name ?? '-' }}</td>
                    <td>{{ $task->due_date ?? '-' }}</td>
                    <td class="buttons">
                        <a class="button show" href="{{ route('tasks.show', $task->id) }}">👁 عرض</a>
                        <a class="button edit" href="{{ route('tasks.edit', $task->id) }}">✏ تعديل</a>
                        <form action="{{ route('tasks.destroy', $task->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('هل أنت متأكد من أنك تريد حذف هذه المهمة؟');">
                            @csrf
                            @method('DELETE')
                            <button class="button delete" type="submit">🗑 حذف</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8">🚫 لا توجد مهام حالياً</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- أزرار أسفل الصفحة -->
    <div class="bottom-buttons">
        <a class="button home" href="{{ route('home') }}">🏠 الرجوع إلى الصفحة الرئيسية</a>
        <a class="button users-list" href="{{ route('users.index') }}">👥 قائمة المستخدمين</a>
    </div>

</body>
</html>
