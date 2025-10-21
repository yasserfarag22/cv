{{-- resources/views/templates/modern.blade.php --}}
    <!DOCTYPE html>
<html lang="{{ LaravelLocalization::getCurrentLocale() }}" dir="{{ LaravelLocalization::getCurrentLocaleDirection() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $cv->personalInfo->full_name ?? 'CV' }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: {{ LaravelLocalization::getCurrentLocaleDirection() === 'rtl' ? "'Cairo', 'Arial', sans-serif" : "'Inter', 'Arial', sans-serif" }};
            line-height: 1.6;
            color: #2d3748;
            background: #fff;
            direction: {{ LaravelLocalization::getCurrentLocaleDirection() }};
        }
        .container {
            max-width: 8.5in;
            margin: 0 auto;
            background: white;
            display: grid;
            grid-template-columns: 300px 1fr;
            min-height: 11in;
        }
        /* Sidebar */
        .sidebar {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 40px 30px;
        }
        .profile-section {
            text-align: center;
            margin-bottom: 40px;
        }
        .profile-image {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            border: 5px solid rgba(255,255,255,0.3);
            margin: 0 auto 20px;
            background: rgba(255,255,255,0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 60px;
            overflow: hidden;
        }
        .name { font-size: 28px; font-weight: bold; margin-bottom: 10px; }
        .job-title { font-size: 16px; opacity: 0.9; font-weight: 300; }
        .sidebar-section { margin-bottom: 35px; }
        .sidebar-title {
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 2px solid rgba(255,255,255,0.3);
            text-transform: uppercase;
            letter-spacing: 1px;
            text-align: {{ LaravelLocalization::getCurrentLocaleDirection() === 'rtl' ? 'right' : 'left' }};
        }
        .contact-item {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 12px;
            font-size: 13px;
            flex-direction: {{ LaravelLocalization::getCurrentLocaleDirection() === 'rtl' ? 'row-reverse' : 'row' }};
        }
        .contact-icon { font-size: 18px; }
        .skill-item { margin-bottom: 12px; }
        .skill-name { font-size: 14px; margin-bottom: 5px; font-weight: 600; }
        .skill-bar {
            width: 100%;
            height: 8px;
            background: rgba(255,255,255,0.2);
            border-radius: 4px;
            overflow: hidden;
        }
        .skill-fill { height: 100%; background: white; border-radius: 4px; }
        .language-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
            font-size: 14px;
            flex-direction: {{ LaravelLocalization::getCurrentLocaleDirection() === 'rtl' ? 'row-reverse' : 'row' }};
        }
        /* Main Content */
        .main-content { padding: 40px; }
        .header-main { margin-bottom: 40px; text-align: {{ LaravelLocalization::getCurrentLocaleDirection() === 'rtl' ? 'right' : 'left' }}; }
        .main-name { font-size: 42px; font-weight: bold; color: #667eea; margin-bottom: 5px; }
        .main-title { font-size: 22px; color: #718096; font-weight: 300; }
        .section { margin-bottom: 35px; }
        .section-title {
            font-size: 24px;
            font-weight: bold;
            color: #667eea;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 3px solid #667eea;
            text-transform: uppercase;
            letter-spacing: 1px;
            text-align: {{ LaravelLocalization::getCurrentLocaleDirection() === 'rtl' ? 'right' : 'left' }};
        }
        .summary { font-size: 15px; line-height: 1.8; color: #4a5568; text-align: justify; }
        .entry {
            margin-bottom: 25px;
            position: relative;
            padding-{{ LaravelLocalization::getCurrentLocaleDirection() === 'rtl' ? 'right' : 'left' }}: 20px;
        }
        .entry:before {
            content: '';
            position: absolute;
        {{ LaravelLocalization::getCurrentLocaleDirection() === 'rtl' ? 'right' : 'left' }}: 0;
            top: 8px;
            width: 10px;
            height: 10px;
            background: #667eea;
            border-radius: 50%;
        }
        .entry-title { font-size: 18px; font-weight: bold; color: #2d3748; margin-bottom: 5px; }
        .entry-subtitle { font-size: 16px; color: #667eea; font-weight: 600; margin-bottom: 5px; }
        .entry-meta { font-size: 14px; color: #718096; margin-bottom: 10px; }
        .entry-description { font-size: 14px; color: #4a5568; line-height: 1.6; }
        ul { margin-{{ LaravelLocalization::getCurrentLocaleDirection() === 'rtl' ? 'right' : 'left' }}: 20px; margin-top: 8px; }
        li { margin-bottom: 5px; color: #4a5568; font-size: 14px; }
        .cert-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; }
        .cert-card {
            background: #f7fafc;
            padding: 15px;
            border-radius: 8px;
            border-{{ LaravelLocalization::getCurrentLocaleDirection() === 'rtl' ? 'right' : 'left' }}: 3px solid #667eea;
        }
        .cert-name { font-weight: bold; font-size: 14px; margin-bottom: 3px; }
        .cert-org { color: #718096; font-size: 13px; }
        .project-card {
            background: #f7fafc;
            padding: 20px;
            border-radius: 12px;
            margin-bottom: 20px;
            border-{{ LaravelLocalization::getCurrentLocaleDirection() === 'rtl' ? 'right' : 'left' }}: 4px solid #667eea;
        }
        .tech-tags { display: flex; flex-wrap: wrap; gap: 8px; margin-top: 10px; }
        .tech-tag {
            background: #667eea;
            color: white;
            padding: 4px 12px;
            border-radius: 12px;
            font-size: 12px;
        }
        @media print {
            body { background: white; }
            .container { box-shadow: none; }
        }
    </style>
</head>
<body>
<div class="container">
    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="profile-section">
            <div class="profile-image">
                @if($cv->personalInfo && $cv->personalInfo->profile_image)
                    <img src="{{ asset('storage/' . $cv->personalInfo->profile_image) }}"
                         style="width: 100%; height: 100%; object-fit: cover;">
                @else
                    👤
                @endif
            </div>
        </div>

        <!-- Contact -->
        @if($cv->personalInfo)
            <div class="sidebar-section">
                <h3 class="sidebar-title">{{ __('resumes.contact') }}</h3>
                @if($cv->personalInfo->phone)
                    <div class="contact-item">
                        <span class="contact-icon">📱</span>
                        <span>{{ $cv->personalInfo->phone }}</span>
                    </div>
                @endif
                @if($cv->personalInfo->email)
                    <div class="contact-item">
                        <span class="contact-icon">✉️</span>
                        <span style="word-break: break-all;">{{ $cv->personalInfo->email }}</span>
                    </div>
                @endif
                @if($cv->personalInfo->city || $cv->personalInfo->country)
                    <div class="contact-item">
                        <span class="contact-icon">📍</span>
                        <span>{{ $cv->personalInfo->city }}@if($cv->personalInfo->city && $cv->personalInfo->country), @endif{{ $cv->personalInfo->country }}</span>
                    </div>
                @endif
                @if($cv->personalInfo->linkedin)
                    <div class="contact-item">
                        <span class="contact-icon">🔗</span>
                        <span style="font-size: 11px;">LinkedIn</span>
                    </div>
                @endif
            </div>
        @endif

        <!-- Skills -->
        @if($cv->skills->count() > 0)
            <div class="sidebar-section">
                <h3 class="sidebar-title">{{ __('resumes.skills') }}</h3>
                @foreach($cv->skills->take(10) as $skill)
                    <div class="skill-item">
                        <div class="skill-name">{{ $skill->skill_name }}</div>
                        <div class="skill-bar">
                            <div class="skill-fill" style="width: {{ $skill->proficiency_percentage ?? 75 }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif

        <!-- Languages -->
        @if($cv->languages->count() > 0)
            <div class="sidebar-section">
                <h3 class="sidebar-title">{{ __('resumes.languages') }}</h3>
                @foreach($cv->languages as $lang)
                    <div class="language-item">
                        <span>{{ $lang->language_name }}</span>
                        <span style="opacity: 0.8;">{{ ucfirst($lang->proficiency_level) }}</span>
                    </div>
                @endforeach
            </div>
        @endif
    </aside>

    <!-- Main Content -->
    <main class="main-content">
        @if($cv->personalInfo)
            <div class="header-main">
                <h1 class="main-name">{{ $cv->personalInfo->full_name }}</h1>
                @if($cv->personalInfo->job_title)
                    <h2 class="main-title">{{ $cv->personalInfo->job_title }}</h2>
                @endif
            </div>
        @endif

        <!-- Summary -->
        @if($cv->personalInfo && $cv->personalInfo->professional_summary)
            <section class="section">
                <h2 class="section-title">{{ __('resumes.about_me') }}</h2>
                <p class="summary">{{ $cv->personalInfo->professional_summary }}</p>
            </section>
        @endif

        <!-- Experience -->
        @if($cv->experiences->count() > 0)
            <section class="section">
                <h2 class="section-title">{{ __('resumes.work_experience') }}</h2>
                @foreach($cv->experiences as $exp)
                    <div class="entry">
                        <h3 class="entry-title">{{ $exp->job_title }}</h3>
                        <p class="entry-subtitle">{{ $exp->company_name }}</p>
                        <p class="entry-meta">{{ $exp->duration }}@if($exp->location) • {{ $exp->location }}@endif</p>
                        @if($exp->description)<p class="entry-description">{{ $exp->description }}</p>@endif
                        @if($exp->achievements)
                            <ul>@foreach($exp->achievements as $a)<li>{{ $a }}</li>@endforeach</ul>
                        @endif
                    </div>
                @endforeach
            </section>
        @endif

        <!-- Education -->
        @if($cv->educations->count() > 0)
            <section class="section">
                <h2 class="section-title">{{ __('resumes.education') }}</h2>
                @foreach($cv->educations as $edu)
                    <div class="entry">
                        <h3 class="entry-title">{{ $edu->degree }} {{ __('resumes.in') }} {{ $edu->field_of_study }}</h3>
                        <p class="entry-subtitle">{{ $edu->institution }}</p>
                        <p class="entry-meta">{{ $edu->duration }}@if($edu->grade) • {{ $edu->grade }}@endif</p>
                    </div>
                @endforeach
            </section>
        @endif

        <!-- Projects -->
        @if($cv->projects->count() > 0)
            <section class="section">
                <h2 class="section-title">{{ __('resumes.projects') }}</h2>
                @foreach($cv->projects as $project)
                    <div class="project-card">
                        <h3 class="entry-title">{{ $project->project_name }}</h3>
                        @if($project->role)<p class="entry-subtitle">{{ $project->role }}</p>@endif
                        <p class="entry-description">{{ $project->description }}</p>
                        @if($project->technologies_used)
                            <div class="tech-tags">
                                @foreach($project->technologies_used as $tech)
                                    <span class="tech-tag">{{ $tech }}</span>
                                @endforeach
                            </div>
                        @endif
                    </div>
                @endforeach
            </section>
        @endif

        <!-- Certifications -->
        @if($cv->certifications->count() > 0)
            <section class="section">
                <h2 class="section-title">{{ __('resumes.certifications') }}</h2>
                <div class="cert-grid">
                    @foreach($cv->certifications as $cert)
                        <div class="cert-card">
                            <p class="cert-name">{{ $cert->certification_name }}</p>
                            <p class="cert-org">{{ $cert->issuing_organization }}</p>
                            <p class="cert-org">{{ $cert->issue_date->format('Y') }}</p>
                        </div>
                    @endforeach
                </div>
            </section>
        @endif
    </main>
</div>
</body>
</html>
