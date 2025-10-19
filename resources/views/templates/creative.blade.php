<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>{{ $cv->personalInfo->full_name ?? 'CV' }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Arial', sans-serif;
            background: linear-gradient(135deg, #ff6b6b 0%, #4ecdc4 100%);
            padding: 30px;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
        .header {
            background: linear-gradient(135deg, #ff6b6b 0%, #ff8e53 100%);
            color: white;
            padding: 40px;
            text-align: center;
            position: relative;
        }
        .profile-circle {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            background: white;
            margin: 0 auto 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 50px;
        }
        .name { font-size: 36px; font-weight: bold; margin-bottom: 10px; }
        .title { font-size: 20px; opacity: 0.95; }
        .content { padding: 40px; }
        .section {
            margin-bottom: 35px;
            position: relative;
        }
        .section-title {
            font-size: 24px;
            font-weight: bold;
            color: #ff6b6b;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .entry {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 12px;
            margin-bottom: 15px;
            border-right: 4px solid #ff6b6b;
        }
        .entry-title { font-weight: bold; font-size: 18px; color: #2d3748; }
        .entry-subtitle { color: #ff6b6b; font-weight: 600; margin: 5px 0; }
        .skills-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
            gap: 10px;
        }
        .skill-badge {
            background: linear-gradient(135deg, #ff6b6b 0%, #ff8e53 100%);
            color: white;
            padding: 10px 15px;
            border-radius: 20px;
            text-align: center;
            font-size: 13px;
            font-weight: 600;
        }
    </style>
</head>
<body>
<div class="container">
    <div class="header">
        <div class="profile-circle">
            @if($cv->personalInfo && $cv->personalInfo->profile_image)
                <img src="{{ asset('storage/' . $cv->personalInfo->profile_image) }}"
                     style="width: 100%; height: 100%; object-fit: cover; border-radius: 50%;">
            @else
                🎨
            @endif
        </div>
        <h1 class="name">{{ $cv->personalInfo->full_name }}</h1>
        @if($cv->personalInfo->job_title)
            <p class="title">{{ $cv->personalInfo->job_title }}</p>
        @endif
    </div>

    <div class="content">
        @if($cv->personalInfo->professional_summary)
            <div class="section">
                <h2 class="section-title">
                    <span>💡</span>
                    <span>نبذة عني</span>
                </h2>
                <p style="line-height: 1.8;">{{ $cv->personalInfo->professional_summary }}</p>
            </div>
        @endif

        @if($cv->experiences->count() > 0)
            <div class="section">
                <h2 class="section-title">
                    <span>💼</span>
                    <span>الخبرات</span>
                </h2>
                @foreach($cv->experiences as $exp)
                    <div class="entry">
                        <p class="entry-title">{{ $exp->job_title }}</p>
                        <p class="entry-subtitle">{{ $exp->company_name }}</p>
                        <p style="color: #718096; font-size: 14px;">{{ $exp->duration }}</p>
                    </div>
                @endforeach
            </div>
        @endif

        @if($cv->skills->count() > 0)
            <div class="section">
                <h2 class="section-title">
                    <span>🛠️</span>
                    <span>المهارات</span>
                </h2>
                <div class="skills-grid">
                    @foreach($cv->skills as $skill)
                        <div class="skill-badge">{{ $skill->skill_name }}</div>
                    @endforeach
                </div>
            </div>
        @endif

        @if($cv->projects->count() > 0)
            <div class="section">
                <h2 class="section-title">
                    <span>🚀</span>
                    <span>المشاريع</span>
                </h2>
                @foreach($cv->projects as $project)
                    <div class="entry">
                        <p class="entry-title">{{ $project->project_name }}</p>
                        <p style="margin-top: 8px;">{{ $project->description }}</p>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
</body>
</html>
