<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>تفاصيل المهمة</title>
    <style>
        body {
            font-family: 'Tahoma', sans-serif;
            background: linear-gradient(135deg, #283E51, #485563);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            padding: 20px;
            color: white;
            direction: rtl;
            overflow: hidden;
        }

        /* خلفية متحركة خفيفة */
        body::before {
            content: "";
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.05) 10%, transparent 60%);
            animation: rotateBg 20s linear infinite;
        }

        @keyframes rotateBg {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        .card {
            background: rgba(255,255,255,0.15);
            padding: 35px 40px;
            border-radius: 18px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.4);
            backdrop-filter: blur(8px);
            max-width: 600px;
            width: 100%;
            z-index: 2;
            animation: fadeIn 0.8s ease-in-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        h1 {
            margin-bottom: 30px;
            color: #fff;
            font-size: 32px;
            text-align: center;
            text-shadow: 2px 2px 10px rgba(0,0,0,0.5);
        }

        .field {
            margin-bottom: 18px;
            font-size: 16px;
        }

        .label {
            font-weight: bold;
            color: #FFD700;
            margin-left: 10px;
        }

        .value {
            color: #fff;
        }

        .status {
            padding: 5px 12px;
            border-radius: 12px;
            font-weight: bold;
            color: white;
        }

        .status.todo { background: linear-gradient(135deg, #FF9800, #E65100); }
        .status.in_progress { background: linear-gradient(135deg, #2196F3, #0D47A1); }
        .status.done { background: linear-gradient(135deg, #4CAF50, #2E7D32); }

        .priority.low { background: linear-gradient(135deg, #8BC34A, #00796B); color: white; padding: 4px 12px; border-radius: 12px; }
        .priority.medium { background: linear-gradient(135deg, #FFC107, #FFA000); color: white; padding: 4px 12px; border-radius: 12px; }
        .priority.high { background: linear-gradient(135deg, #F44336, #C2185B); color: white; padding: 4px 12px; border-radius: 12px; }

        a.back-btn {
            display: block;
            text-align: center;
            margin-top: 30px;
            padding: 12px 25px;
            background: linear-gradient(135deg, #607D8B, #455A64);
            color: white;
            border-radius: 15px;
            font-weight: bold;
            font-size: 16px;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        a.back-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 15px rgba(0,0,0,0.3);
        }
    </style>
</head>
<body>

<div class="card">
    <h1>{{ $task->title }}</h1>

    <div class="field"><span class="label">الوصف:</span> <span class="value">{{ $task->description ?? '-' }}</span></div>
    <div class="field"><span class="label">الحالة:</span> <span class="status {{ $task->status }}">{{ ucfirst(str_replace('_',' ',$task->status)) }}</span></div>
    <div class="field"><span class="label">الأولوية:</span>
        <span class="priority {{ $task->priority ?? '' }}">
            {{ $task->priority ? ucfirst($task->priority) : '-' }}
        </span>
    </div>
    <div class="field"><span class="label">المسؤول:</span> <span class="value">{{ $task->assignee->name ?? '-' }}</span></div>
    <div class="field"><span class="label">تاريخ التسليم:</span> <span class="value">{{ $task->due_date ?? '-' }}</span></div>

    <a class="back-btn" href="{{ route('tasks.index') }}">⬅ الرجوع لقائمة المهام</a>
</div>

</body>
</html>
