<!-- resources/views/users/show.blade.php -->
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تفاصيل المستخدم</title>
    <style>
        body {
            font-family: 'Tahoma', sans-serif;
            background: linear-gradient(135deg, #283E51, #485563);
            color: #fff;
            margin: 0;
            padding: 40px 20px;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            direction: rtl;
            text-align: right;
        }

        .card {
            background: rgba(255,255,255,0.95);
            color: #333;
            padding: 35px 30px;
            border-radius: 20px;
            box-shadow: 0 12px 35px rgba(0,0,0,0.35);
            max-width: 700px;
            width: 100%;
            animation: fadeIn 0.8s ease;
        }

        h1, h2 {
            text-align: center;
            font-weight: bold;
            color: #3A8DFF;
            text-shadow: 1px 1px 4px rgba(0,0,0,0.2);
        }

        h1 { font-size: 28px; margin-bottom: 25px; }
        h2 { font-size: 24px; margin-top: 30px; margin-bottom: 15px; }

        .field {
            margin-bottom: 15px;
        }

        .label {
            font-weight: bold;
            color: #555;
            display: inline-block;
            width: 130px;
        }

        .value {
            color: #333;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            direction: rtl;
        }

        th, td {
            padding: 10px;
            text-align: center;
            border-bottom: 1px solid #ddd;
            font-size: 14px;
        }

        th {
            background: linear-gradient(135deg, #4CAF50, #2E7D32);
            color: white;
            font-size: 15px;
        }

        tr:nth-child(even) { background-color: #f9f9f9; }
        tr:hover { background-color: #e8f5e9; }

        a.back-btn {
            display: block;
            margin-top: 15px;
            text-decoration: none;
            padding: 12px 20px;
            background: linear-gradient(135deg, #607D8B, #455A64);
            color: white;
            border-radius: 12px;
            text-align: center;
            font-weight: bold;
            transition: transform 0.2s, opacity 0.2s;
        }

        a.back-btn:hover {
            transform: scale(1.05);
            opacity: 0.9;
        }

        @keyframes fadeIn {
            from {opacity: 0; transform: translateY(20px);}
            to {opacity: 1; transform: translateY(0);}
        }
    </style>
</head>
<body>

<div class="card">
    <h1>تفاصيل المستخدم</h1>

    <div class="field">
        <span class="label">المعرف (ID):</span>
        <span class="value">{{ $user->id }}</span>
    </div>

    <div class="field">
        <span class="label">الاسم:</span>
        <span class="value">{{ $user->name }}</span>
    </div>

    <div class="field">
        <span class="label">البريد الإلكتروني:</span>
        <span class="value">{{ $user->email }}</span>
    </div>

    <h2>المهام الموكلة إليه</h2>

    @if($user->tasks && $user->tasks->count())
        <table>
            <thead>
                <tr>
                    <th>المعرف</th>
                    <th>العنوان</th>
                    <th>الحالة</th>
                    <th>الأولوية</th>
                    <th>تاريخ التسليم</th>
                </tr>
            </thead>
            <tbody>
                @foreach($user->tasks as $task)
                    <tr>
                        <td>{{ $task->id }}</td>
                        <td>{{ $task->title }}</td>
                        <td>{{ $task->status }}</td>
                        <td>{{ $task->priority ?? '-' }}</td>
                        <td>{{ $task->due_date ?? '-' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p style="text-align:center; margin-top:10px;">لا توجد مهام موكلة لهذا المستخدم</p>
    @endif

    <!-- زر إضافة مهمة جديدة لهذا المستخدم -->
    <a class="back-btn" href="{{ route('tasks.create', ['user_id' => $user->id]) }}" style="background: linear-gradient(135deg, #4CAF50, #2E7D32);">
        ➕ إضافة مهمة جديدة لهذا المستخدم
    </a>

    <a class="back-btn" href="{{ route('users.index') }}">⬅ الرجوع لقائمة المستخدمين</a>
</div>

</body>
</html>
