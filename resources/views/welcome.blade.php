<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CV Builder - أنشئ سيرتك الذاتية الاحترافية</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
        }

        .container {
            max-width: 1200px;
            padding: 40px 20px;
            text-align: center;
        }

        .logo {
            font-size: 60px;
            margin-bottom: 20px;
        }

        h1 {
            font-size: 48px;
            margin-bottom: 20px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
        }

        .subtitle {
            font-size: 24px;
            margin-bottom: 40px;
            opacity: 0.9;
        }

        .features {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
            margin: 60px 0;
        }

        .feature {
            background: rgba(255,255,255,0.1);
            padding: 30px;
            border-radius: 15px;
            backdrop-filter: blur(10px);
            transition: transform 0.3s;
        }

        .feature:hover {
            transform: translateY(-10px);
            background: rgba(255,255,255,0.15);
        }

        .feature-icon {
            font-size: 48px;
            margin-bottom: 15px;
        }

        .feature h3 {
            font-size: 22px;
            margin-bottom: 10px;
        }

        .feature p {
            opacity: 0.9;
            line-height: 1.6;
        }

        .cta-buttons {
            display: flex;
            gap: 20px;
            justify-content: center;
            flex-wrap: wrap;
            margin-top: 40px;
        }

        .btn {
            padding: 15px 40px;
            border-radius: 50px;
            text-decoration: none;
            font-size: 18px;
            font-weight: bold;
            transition: all 0.3s;
            display: inline-block;
        }

        .btn-primary {
            background: white;
            color: #667eea;
        }

        .btn-primary:hover {
            transform: scale(1.05);
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        }

        .btn-secondary {
            background: transparent;
            color: white;
            border: 2px solid white;
        }

        .btn-secondary:hover {
            background: white;
            color: #667eea;
        }

        .stats {
            display: flex;
            justify-content: center;
            gap: 60px;
            margin: 60px 0;
            flex-wrap: wrap;
        }

        .stat {
            text-align: center;
        }

        .stat-number {
            font-size: 48px;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .stat-label {
            font-size: 18px;
            opacity: 0.9;
        }

        @media (max-width: 768px) {
            h1 {
                font-size: 32px;
            }

            .subtitle {
                font-size: 18px;
            }

            .features {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
<div class="container">
    <div class="logo">📄</div>
    <h1>أنشئ سيرتك الذاتية الاحترافية</h1>
    <p class="subtitle">في دقائق معدودة بقوالب احترافية متوافقة مع أنظمة ATS</p>

    <div class="cta-buttons">
        @auth
            <a href="{{ route('dashboard') }}" class="btn btn-primary">
                الذهاب إلى لوحة التحكم
            </a>
        @else
            <a href="{{ route('register') }}" class="btn btn-primary">
                ابدأ مجاناً الآن
            </a>
            <a href="{{ route('login') }}" class="btn btn-secondary">
                تسجيل الدخول
            </a>
        @endauth
    </div>

    <div class="stats">
        <div class="stat">
            <div class="stat-number">5+</div>
            <div class="stat-label">قوالب احترافية</div>
        </div>
        <div class="stat">
            <div class="stat-number">100%</div>
            <div class="stat-label">متوافق مع ATS</div>
        </div>
        <div class="stat">
            <div class="stat-number">مجاني</div>
            <div class="stat-label">تماماً</div>
        </div>
    </div>

    <div class="features">
        <div class="feature">
            <div class="feature-icon">🎨</div>
            <h3>قوالب احترافية</h3>
            <p>اختر من بين مجموعة متنوعة من القوالب الجاهزة المصممة بعناية</p>
        </div>

        <div class="feature">
            <div class="feature-icon">⭐</div>
            <h3>متوافق مع ATS</h3>
            <p>سيرتك الذاتية ستمر بسهولة من خلال أنظمة تتبع المتقدمين</p>
        </div>

        <div class="feature">
            <div class="feature-icon">📊</div>
            <h3>تحليل ATS</h3>
            <p>احصل على تقييم فوري لمدى توافق سيرتك الذاتية مع معايير ATS</p>
        </div>

        <div class="feature">
            <div class="feature-icon">📥</div>
            <h3>تصدير متعدد</h3>
            <p>صدر سيرتك الذاتية بصيغة PDF أو Word بنقرة واحدة</p>
        </div>

        <div class="feature">
            <div class="feature-icon">🔄</div>
            <h3>سهل التحديث</h3>
            <p>عدل وحدث سيرتك الذاتية في أي وقت بكل سهولة</p>
        </div>

        <div class="feature">
            <div class="feature-icon">🔒</div>
            <h3>آمن ومحمي</h3>
            <p>بياناتك محمية ومشفرة بأعلى معايير الأمان</p>
        </div>
    </div>

    <div style="margin-top: 60px; opacity: 0.8;">
        <p>© 2025 CV Builder. جميع الحقوق محفوظة.</p>
    </div>
</div>
</body>
</html>
