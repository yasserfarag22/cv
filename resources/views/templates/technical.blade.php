<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ $cv->personalInfo->full_name ?? 'CV' }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Courier New', monospace;
            background: #1e1e1e;
            color: #d4d4d4;
            padding: 20px;
        }
        .terminal {
            max-width: 900px;
            margin: 0 auto;
            background: #1e1e1e;
            border: 2px solid #3c3c3c;
            border-radius: 8px;
            padding: 20px;
        }
        .terminal-header {
            display: flex;
            gap: 8px;
            margin-bottom: 20px;
        }
        .dot {
            width: 12px;
            height: 12px;
            border-radius: 50%;
        }
        .red { background: #ff5f56; }
        .yellow { background: #ffbd2e; }
        .green { background: #27c93f; }
        .prompt { color: #4ec9b0; }
        .command { color: #569cd6; }
        .output { color: #ce9178; }
        .name { font-size: 32px; color: #4ec9b0; font-weight: bold; margin: 20px 0; }
        .section {
            margin: 25px 0;
            padding-right: 20px;
        }
        .section-title {
            color: #569cd6;
            font-size: 18px;
            margin-bottom: 10px;
        }
        .entry { margin-bottom: 15px; padding-right: 15px; }
        .entry-title { color: #4ec9b0; font-weight: bold; }
        .tech-stack {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 10px;
        }
        .tech-tag {
            background: #264f78;
            color: #4ec9b0;
            padding: 4px 10px;
            border-radius: 4px;
            font-size: 12px;
        }
    </style>
</head>
<body>
<div class="terminal">
    <div class="terminal-header">
        <div class="dot red"></div>
        <div class="dot yellow"></div>
        <div class="dot green"></div>
    </div>

    <p class="prompt">$ ./display_cv.sh</p>
    <h1 class="name">{{ $cv->personalInfo->full_name }}</h1>
    <p class="output">{{ $cv->personalInfo->job_title }}</p>
    <p style="margin: 10px 0;">{{ $cv->personalInfo->email }} | {{ $cv->personalInfo->phone }}</p>

    @if($cv->personalInfo->professional_summary)
        <div class="section">
            <p class="command">cat README.md</p>
            <p class="output">{{ $cv->personalInfo->professional_summary }}</p>
        </div>
    @endif

    @if($cv->skills->count() > 0)
        <div class="section">
            <p class="command">ls skills/</p>
            <div class="tech-stack">
                @foreach($cv->skills as $skill)
                    <span class="tech-tag">{{ $skill->skill_name }}</span>
                @endforeach
            </div>
        </div>
    @endif

    @if($cv->experiences->count() > 0)
        <div class="section">
            <p class="command">cat experience.log</p>
            @foreach($cv->experiences as $exp)
                <div class="entry">
                    <p class="entry-title">[{{ $exp->job_title }}] @ {{ $exp->company_name }}</p>
                    <p class="output">{{ $exp->duration }}</p>
                    @if($exp->description)
                        <p style="margin-top: 5px;">{{ $exp->description }}</p>
                    @endif
                </div>
            @endforeach
        </div>
    @endif

    @if($cv->projects->count() > 0)
        <div class="section">
            <p class="command">git log --projects</p>
            @foreach($cv->projects as $project)
                <div class="entry">
                    <p class="entry-title">└─ {{ $project->project_name }}</p>
                    <p style="margin-top: 5px;">{{ $project->description }}</p>
                    @if($project->technologies_used)
                        <div class="tech-stack">
                            @foreach($project->technologies_used as $tech)
                                <span class="tech-tag">{{ $tech }}</span>
                            @endforeach
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
    @endif

    @if($cv->educations->count() > 0)
        <div class="section">
            <p class="command">cat education.txt</p>
            @foreach($cv->educations as $edu)
                <div class="entry">
                    <p class="entry-title">{{ $edu->degree }} in {{ $edu->field_of_study }}</p>
                    <p class="output">{{ $edu->institution }} | {{ $edu->duration }}</p>
                </div>
            @endforeach
        </div>
    @endif

    <p class="prompt" style="margin-top: 30px;">$ _</p>
</div>
</body>
</html>
