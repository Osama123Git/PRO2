<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>قائمة المستخدمين</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: "Tahoma", sans-serif;
            background: linear-gradient(135deg, #283E51, #485563);
            color: white;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 30px 0;
        }

        h1 {
            font-size: 38px;
            margin-bottom: 25px;
            text-shadow: 2px 2px 8px rgba(0,0,0,0.6);
        }

        .table-container {
            width: 90%;
            max-width: 1000px;
            background-color: rgba(255,255,255,0.95);
            border-radius: 15px;
            padding: 25px;
            color: #333;
            box-shadow: 0 10px 25px rgba(0,0,0,0.35);
            margin-bottom: 25px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
            direction: rtl;
        }

        th, td {
            padding: 14px;
            text-align: center;
            border-bottom: 1px solid #ddd;
            font-size: 16px;
        }

        th {
            background: linear-gradient(135deg, #4CAF50, #2E7D32);
            color: white;
            font-size: 18px;
        }

        tr:nth-child(even) { background-color: #f9f9f9; }
        tr:hover { background-color: #f1f1f1; }

        .buttons {
            display: flex;
            justify-content: center;
            gap: 8px;
            flex-wrap: wrap;
        }

        a.button, button.button {
            padding: 8px 15px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            border: none;
            cursor: pointer;
            transition: transform 0.2s, opacity 0.2s;
            font-size: 14px;
        }

        a.button.add {
            background: linear-gradient(135deg, #4CAF50, #2E7D32);
            color: white;
            display: inline-block;
            margin-bottom: 15px;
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
            padding: 12px 20px;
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

    </style>
</head>
<body>

    <h1>📋 قائمة المستخدمين</h1>

    <div class="table-container">
        <a class="button add" href="{{ route('users.create') }}">➕ إضافة مستخدم جديد</a>

        <table>
            <thead>
                <tr>
                    <th>المعرف</th>
                    <th>الاسم</th>
                    <th>البريد الإلكتروني</th>
                    <th>الإجراءات</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                <tr>
                    <td>{{ $user->id }}</td>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td class="buttons">
                        <a class="button show" href="{{ route('users.show', $user->id) }}">👁 عرض</a>
                        <a class="button edit" href="{{ route('users.edit', $user->id) }}">✏ تعديل</a>
                        <form action="{{ route('users.destroy', $user->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('هل أنت متأكد من أنك تريد حذف هذا المستخدم؟');">
                            @csrf
                            @method('DELETE')
                            <button class="button delete" type="submit">🗑 حذف</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4">لا يوجد مستخدمون حالياً</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- أزرار أسفل الصفحة -->
    <div class="bottom-buttons">
        <a class="button home" href="{{ route('home') }}">🏠 الرجوع إلى الصفحة الرئيسية</a>
        <a class="button show" href="{{ route('tasks.index') }}">🗂️ قائمة المهام</a>
    </div>

</body>
</html>
