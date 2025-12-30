<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Resume | {{ $profile->name }}</title>
    
    <style>
        /* 1. LOAD FONT (Standard Import) */
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap');

        /* 2. COLORS */
        :root {
            --fresh-sky: #00A7E1;
            --ink-black: #00171F;
            --deep-space: #003459;
            --cerulean: #007EA7;
        }

        /* 3. LAYOUT */
        @page { margin: 0px; }
        body {
            /* Fallback to Helvetica if Poppins still fails, but RemoteEnabled should fix it */
            font-family: 'Poppins', Helvetica, sans-serif;
            margin: 0px;
            padding: 50px;
            color: #00171F;
            line-height: 1.4;
            font-size: 13px;
        }

        /* HEADER */
        .header {
            text-align: left; /* Align left looks more professional for this style */
            border-bottom: 3px solid #00A7E1;
            padding-bottom: 20px;
            margin-bottom: 25px;
        }
        h1 {
            color: #00171F;
            font-size: 36px;
            font-weight: 700;
            margin: 0;
            text-transform: uppercase;
            letter-spacing: -0.5px;
        }
        .subtitle {
            color: #007EA7;
            font-size: 14px;
            font-weight: 500;
            margin-top: 5px;
        }
        .about {
            margin-top: 15px;
            color: #4b5563;
            max-width: 90%;
            font-size: 12px;
            line-height: 1.6;
        }

        /* SECTIONS */
        h2 {
            color: #003459;
            font-size: 16px;
            font-weight: 800;
            text-transform: uppercase;
            border-bottom: 1px solid #e5e7eb;
            margin-top: 30px;
            margin-bottom: 15px;
            padding-bottom: 5px;
            letter-spacing: 1px;
        }

        /* SKILLS */
        .skill-tag {
            display: inline-block;
            background-color: #00171F;
            color: white;
            font-size: 10px;
            font-weight: bold;
            padding: 6px 10px; /* Bigger badges */
            border-radius: 4px;
            margin-right: 5px;
            margin-bottom: 8px;
        }
        .skill-category {
            color: #00A7E1;
        }

        /* PROJECTS & EDUCATION */
        .item {
            margin-bottom: 20px;
            page-break-inside: avoid;
        }
        .item-header {
            margin-bottom: 4px;
        }
        .item-title {
            font-size: 15px;
            font-weight: 700;
            color: #00171F;
            display: inline-block;
        }
        .item-link {
            font-size: 12px;
            color: #007EA7;
            text-decoration: none;
            margin-left: 5px;
        }
        .item-sub {
            font-size: 12px;
            color: #007EA7;
            font-weight: 600;
            margin-top: 2px;
        }
        .tech-stack {
            font-size: 11px;
            color: #555;
            font-style: italic;
            margin-bottom: 6px;
        }
        .tech-stack span {
            color: #003459;
            font-weight: 600;
        }
        .description {
            color: #374151;
            font-size: 12px;
            text-align: justify;
        }
        .date {
            float: right;
            font-size: 12px;
            color: #007EA7;
            font-weight: bold;
        }
    </style>
</head>
<body>

    <div class="header">
        <h1>{{ $profile->name }}</h1>
        <div class="subtitle">
            {{ $profile->email }} 
            @if($profile->address) | {{ $profile->address }} @endif
        </div>
        <div class="about">
            {{ $profile->about_me }}
        </div>
    </div>

    <h2>Technical Skills</h2>
    <div>
        @foreach($skills as $skill)
            <span class="skill-tag">
                {{ $skill->name }} <span class="skill-category">• {{ $skill->category }}</span>
            </span>
        @endforeach
    </div>

    <h2>Featured Projects</h2>
    @foreach($projects as $project)
        <div class="item">
            <div class="item-header">
                <span class="item-title">{{ $project->title }}</span>
                @if($project->project_link)
                    <a href="{{ $project->project_link }}" class="item-link">(View Code)</a>
                @endif
            </div>
            <div class="tech-stack">
                Built with: <span>{{ $project->tech_stack }}</span>
            </div>
            <div class="description">
                {{ $project->description }}
            </div>
        </div>
    @endforeach

    <h2>Education</h2>
    @foreach($educations as $edu)
        <div class="item">
            <div class="date">
                {{ \Carbon\Carbon::parse($edu->start_date)->format('Y') }} - 
                {{ $edu->end_date ? \Carbon\Carbon::parse($edu->end_date)->format('Y') : 'Present' }}
            </div>
            <div class="item-title">{{ $edu->school }}</div>
            <div class="item-sub">{{ $edu->degree }}</div>
            <div class="description" style="margin-top: 5px;">
                {{ $edu->description }}
            </div>
        </div>
    @endforeach

    <div style="text-align: center; margin-top: 50px; color: #999; font-size: 10px; border-top: 1px solid #eee; padding-top: 10px;">
        Generated by Godwin's Resume System
    </div>

</body>
</html>