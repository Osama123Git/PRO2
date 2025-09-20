<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>الصفحة الرئيسية</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Tahoma', sans-serif;
            background: linear-gradient(135deg, #283E51, #485563); /* تدرج أزرق رمادي احترافي */
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            align-items: center;
            color: white;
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
            background: radial-gradient(circle, rgba(255,255,255,0.1) 10%, transparent 60%);
            animation: rotateBg 20s linear infinite;
        }

        @keyframes rotateBg {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        .container {
            z-index: 2;
            text-align: center;
            background: rgba(255,255,255,0.15); /* أبيض شفاف */
            padding: 50px;
            border-radius: 18px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.4);
            backdrop-filter: blur(8px);
            margin-top: 60px;
        }

        h1.project-name {
            font-size: 44px;
            margin-bottom: 15px;
            color: #f1f1f1;
            text-shadow: 2px 2px 10px rgba(0,0,0,0.6);
        }

        p.description {
            font-size: 19px;
            margin-bottom: 35px;
            color: #e0e0e0;
        }

        .buttons {
            display: flex;
            justify-content: center;
            gap: 20px;
            flex-wrap: wrap;
        }

        a.button {
            display: inline-block;
            padding: 14px 30px;
            font-size: 18px;
            font-weight: bold;
            color: white;
            border-radius: 10px;
            text-decoration: none;
            transition: all 0.3s ease;
            box-shadow: 0 6px 15px rgba(0,0,0,0.25);
        }

        a.button.tasks {
            background: linear-gradient(135deg, #4CAF50, #2E7D32); /* أخضر */
        }

        a.button.users {
            background: linear-gradient(135deg, #FF9800, #E65100); /* برتقالي */
        }

        a.button:hover {
            transform: translateY(-4px) scale(1.05);
            box-shadow: 0 10px 22px rgba(0,0,0,0.35);
        }

        /* فريق المشروع */
        .team-section {
            z-index: 2;
            margin-bottom: 50px;
            text-align: center;
        }

        .team-section h2 {
            font-size: 26px;
            margin-bottom: 20px;
            text-shadow: 1px 1px 6px rgba(0,0,0,0.4);
        }

        .team {
            display: flex;
            gap: 20px;
            justify-content: center;
            flex-wrap: wrap;
        }

        .member {
            padding: 14px 25px;
            border-radius: 12px;
            font-size: 17px;
            font-weight: bold;
            color: #fff;
            box-shadow: 0 5px 12px rgba(0,0,0,0.25);
            transition: transform 0.3s ease;
        }

        .member:hover {
            transform: translateY(-6px) scale(1.08);
        }

        /* ألوان مختلفة لكل عضو */
        .member:nth-child(1) {
            background: linear-gradient(135deg, #1976D2, #0D47A1); /* أزرق */
        }

        .member:nth-child(2) {
            background: linear-gradient(135deg, #C2185B, #880E4F); /* أحمر غامق */
        }

        .member:nth-child(3) {
            background: linear-gradient(135deg, #00796B, #004D40); /* أخضر تركوازي */
        }
    </style>
</head>
<body>

<div class="container">
    <h1 class="project-name"> نظام إدارة المهام لفريق العمل</h1>
    <p class="description">منصة احترافية لإدارة المهام والمستخدمين بكل سهولة ومرونة</p>

    <div class="buttons">
        <a class="button tasks" href="{{ route('tasks.index') }}">📋 قائمة المهام</a>
        <a class="button users" href="{{ route('users.index') }}">👥 قائمة المستخدمين</a>
    </div>
</div>

<div class="team-section">
    <h2>👨‍💻 منشئو المشروع</h2>
    <div class="team">
        <div class="member">عاصم المناري</div>
        <div class="member">محمد رضوان</div>
        <div class="member">أسامة صادق</div>
    </div>
</div>

</body>
</html>
