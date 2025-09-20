<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>إضافة مستخدم جديد</title>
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

        input {
            width: 100%;
            padding: 12px;
            margin-top: 6px;
            border-radius: 10px;
            border: 1px solid #ccc;
            font-size: 15px;
            box-sizing: border-box;
            transition: border-color 0.3s, box-shadow 0.3s;
        }

        input:focus {
            border-color: #3A8DFF;
            box-shadow: 0 0 8px rgba(58, 141, 255, 0.4);
            outline: none;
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

        a.back-link {
            display: block;
            text-align: center;
            margin-top: 18px;
            text-decoration: none;
            color: #2196F3;
            font-weight: bold;
            transition: color 0.3s;
        }

        a.back-link:hover {
            text-decoration: underline;
            color: #0d6efd;
        }

        @keyframes fadeIn {
            from {opacity: 0; transform: translateY(20px);}
            to {opacity: 1; transform: translateY(0);}
        }
    </style>
</head>
<body>

<div class="form-container">
    <h1>➕ إضافة مستخدم جديد</h1>

    <form action="{{ route('users.store') }}" method="POST">
        @csrf

        <label>👤 الاسم:</label>
        <input type="text" name="name" value="{{ old('name') }}" required>

        <label>📧 البريد الإلكتروني:</label>
        <input type="email" name="email" value="{{ old('email') }}" required>

        <label>🔑 كلمة السر:</label>
        <input type="password" name="password" required>

        <button type="submit">💾 حفظ المستخدم</button>
    </form>

    <a class="back-link" href="{{ route('users.index') }}">⬅ الرجوع لقائمة المستخدمين</a>
</div>

</body>
</html>
