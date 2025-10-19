<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>{{ $cv->personalInfo->full_name ?? 'CV' }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Times New Roman', serif;
            line-height: 1.6;
            color: #000;
            max-width: 8.5in;
            margin: 0 auto;
            padding: 0.5in;
        }
        .header {
            text-align: center;
            border-bottom: 3px solid #000;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        .name { font-size: 36px; font-weight: bold; margin-bottom: 8px; }
        .title { font-size: 18px; margin-bottom: 15px; }
        .contact { font-size: 12px; }
        .section { margin-bottom: 25px; }
        .section-title {
            font-size: 18px;
            font-weight: bold;
            border-bottom: 2px solid #000;
            padding-bottom: 5px;
            margin-bottom: 15px;
            text-transform: uppercase;
        }
        .entry { margin-bottom: 20px; }
        .entry-title { font-weight: bold; font-size: 14px; }
        .entry-company { font-style: italic; margin-bottom: 3px; }
        .entry-date { font-size: 12px; color: #555; margin-bottom: 8px; }
        ul { margin-right: 20px; }
        li { margin-bottom: 5px; font-size: 13px; }
    </style>
</head>
<body>
<div class="header">
    <h1 class="name">{{ $cv->personalInfo->full_name }}</h1>
    @if($cv->personalInfo->job_title)
        <p class="title">{{ $cv->personalInfo->job_title }}</p>
    @endif
    <p class="contact">
        {{ $cv->personalInfo->phone }} • {{ $cv->personalInfo->email }}
        @if($cv->personalInfo->city) • {{ $cv->personalInfo->city }}, {{ $cv->personalInfo->country }}@endif
    </p>
</div>

@if($cv->personalInfo->professional_summary)
    <div class="section">
        <h2 class="section-title">Professional Summary</h2>
        <p>{{ $cv->personalInfo->professional_summary }}</p>
    </div>
@endif

@if($cv->experiences->count() > 0)
    <div class="section">
        <h2 class="section-title">Work Experience</h2>
        @foreach($cv->experiences as $exp)
            <div class="entry">
                <p class="entry-title">{{ $exp->job_title }}</p>
                <p class="entry-company">{{ $exp->company_name }}@if($exp->location), {{ $exp->location }}@endif</p>
                <p class="entry-date">{{ $exp->duration }}</p>
                @if($exp->description)<p>{{ $exp->description }}</p>@endif
                @if($exp->achievements)
                    <ul>
                        @foreach($exp->achievements as $a)<li>{{ $a }}</li>@endforeach
                    </ul>
                @endif
            </div>
        @endforeach
    </div>
@endif

@if($cv->educations->count() > 0)
    <div class="section">
        <h2 class="section-title">Education</h2>
        @foreach($cv->educations as $edu)
            <div class="entry">
                <p class="entry-title">{{ $edu->degree }} in {{ $edu->field_of_study }}</p>
                <p class="entry-company">{{ $edu->institution }}</p>
                <p class="entry-date">{{ $edu->duration }}@if($edu->grade) • {{ $edu->grade }}@endif</p>
            </div>
        @endforeach
    </div>
@endif

@if($cv->skills->count() > 0)
    <div class="section">
        <h2 class="section-title">Skills</h2>
        <p>{{ $cv->skills->pluck('skill_name')->implode(', ') }}</p>
    </div>
@endif

@if($cv->certifications->count() > 0)
    <div class="section">
        <h2 class="section-title">Certifications</h2>
        @foreach($cv->certifications as $cert)
            <p><strong>{{ $cert->certification_name }}</strong> - {{ $cert->issuing_organization }} ({{ $cert->issue_date->format('Y') }})</p>
        @endforeach
    </div>
@endif
</body>
</html>
