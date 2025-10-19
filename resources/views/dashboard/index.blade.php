@extends('layouts.dashboard')

@section('title', 'لوحة التحكم')

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">لوحة التحكم</h1>
            <p class="page-subtitle">مرحباً بك في منصة إنشاء السير الذاتية الاحترافية</p>
        </div>
        <a href="{{ route('cv.create') }}" class="btn btn-primary">
            <span>➕</span>
            <span>إنشاء CV جديد</span>
        </a>
    </div>

    <!-- Stats Cards -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
                📋
            </div>
            <div class="stat-value">{{ $cvCount ?? 0 }}</div>
            <div class="stat-label">إجمالي السير الذاتية</div>
        </div>

        <div class="stat-card">
            <div class="stat-icon" style="background: linear-gradient(135deg, #48bb78 0%, #38a169 100%); color: white;">
                ✓
            </div>
            <div class="stat-value">{{ $publishedCount ?? 0 }}</div>
            <div class="stat-label">منشورة</div>
        </div>

        <div class="stat-card">
            <div class="stat-icon" style="background: linear-gradient(135deg, #ed8936 0%, #dd6b20 100%); color: white;">
                📝
            </div>
            <div class="stat-value">{{ $draftCount ?? 0 }}</div>
            <div class="stat-label">مسودات</div>
        </div>

        <div class="stat-card">
            <div class="stat-icon" style="background: linear-gradient(135deg, #4299e1 0%, #3182ce 100%); color: white;">
                ⭐
            </div>
            <div class="stat-value">5</div>
            <div class="stat-label">قوالب متاحة</div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="card">
        <h2 class="card-header">إجراءات سريعة</h2>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 15px;">
            <a href="{{ route('cv.create') }}" class="btn btn-primary" style="justify-content: center;">
                <span>➕</span>
                <span>إنشاء سيرة ذاتية جديدة</span>
            </a>
            <a href="{{ route('cv.index') }}" class="btn btn-secondary" style="justify-content: center;">
                <span>📋</span>
                <span>عرض كل السير الذاتية</span>
            </a>
        </div>
    </div>

    <!-- Recent CVs -->
    <div class="card">
        <h2 class="card-header">آخر السير الذاتية</h2>
        @if($recentCvs->count() > 0)
            <div class="cv-grid">
                @foreach($recentCvs as $cv)
                    <div class="cv-card">
                        <span class="cv-template-badge">{{ $cv->template->name ?? 'قالب افتراضي' }}</span>
                        <h3 style="margin-top: 30px; margin-bottom: 10px; font-size: 18px;">{{ $cv->title }}</h3>
                        <p style="color: #718096; font-size: 14px;">
                            آخر تحديث: {{ $cv->updated_at->diffForHumans() }}
                        </p>
                        <span class="cv-status status-{{ $cv->status }}">
                        {{ $cv->status === 'draft' ? 'مسودة' : 'منشورة' }}
                    </span>
                        <div class="cv-actions">
                            <a href="{{ route('cv.edit', $cv->slug) }}" class="btn btn-primary">تعديل</a>
                            <a href="{{ route('cv.preview', $cv->slug) }}" class="btn btn-secondary">معاينة</a>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <p style="text-align: center; padding: 40px; color: #718096;">
                لم تقم بإنشاء أي سيرة ذاتية بعد. ابدأ الآن!
            </p>
        @endif
    </div>
@endsection
