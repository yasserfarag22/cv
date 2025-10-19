@extends('layouts.dashboard')

@section('title', 'سيرتي الذاتية')

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">سيرتي الذاتية</h1>
            <p class="page-subtitle">إدارة جميع السير الذاتية الخاصة بك</p>
        </div>
        <a href="{{ route('cv.create') }}" class="btn btn-primary">
            <span>➕</span>
            <span>إنشاء CV جديد</span>
        </a>
    </div>

    @if($cvs->count() > 0)
        <div class="cv-grid">
            @foreach($cvs as $cv)
                <div class="cv-card">
                    <span class="cv-template-badge">{{ $cv->template->name }}</span>

                    @if($cv->template->is_ats_friendly)
                        <span style="position: absolute; top: 15px; right: 15px; background: #48bb78; color: white; padding: 5px 10px; border-radius: 20px; font-size: 11px;">
                    ✓ ATS
                </span>
                    @endif

                    <h3 style="margin-top: 30px; margin-bottom: 10px; font-size: 20px; font-weight: bold;">
                        {{ $cv->title }}
                    </h3>

                    @if($cv->personalInfo)
                        <p style="color: #718096; font-size: 14px; margin-bottom: 5px;">
                            {{ $cv->personalInfo->full_name }}
                        </p>
                        @if($cv->personalInfo->job_title)
                            <p style="color: #a0aec0; font-size: 13px;">
                                {{ $cv->personalInfo->job_title }}
                            </p>
                        @endif
                    @endif

                    <div style="margin: 15px 0;">
                <span class="cv-status status-{{ $cv->status }}">
                    {{ $cv->status === 'draft' ? '📝 مسودة' : '✓ منشورة' }}
                </span>
                    </div>

                    <p style="color: #a0aec0; font-size: 13px; margin-bottom: 15px;">
                        آخر تحديث: {{ $cv->updated_at->diffForHumans() }}
                    </p>

                    <div style="display: flex; gap: 8px; flex-wrap: wrap; margin-top: 15px; padding-top: 15px; border-top: 1px solid #e2e8f0;">
                        <a href="{{ route('cv.edit', $cv->slug) }}" class="btn btn-primary" style="flex: 1; justify-content: center; padding: 10px;">
                            ✏️ تعديل
                        </a>
                        <a href="{{ route('cv.preview', $cv->slug) }}" class="btn btn-secondary" style="flex: 1; justify-content: center; padding: 10px;" target="_blank">
                            👁️ معاينة
                        </a>
                    </div>

                    <div style="display: flex; gap: 8px; margin-top: 10px;">
                        <a href="{{ route('cv.export.pdf', $cv->slug) }}" class="btn btn-success" style="flex: 1; justify-content: center; padding: 10px; font-size: 13px;">
                            📥 PDF
                        </a>
                        <form method="POST" action="{{ route('cv.duplicate', $cv->slug) }}" style="flex: 1;">
                            @csrf
                            <button type="submit" class="btn btn-secondary" style="width: 100%; justify-content: center; padding: 10px; font-size: 13px;">
                                📋 نسخ
                            </button>
                        </form>
                        <form method="POST" action="{{ route('cv.destroy', $cv->slug) }}" style="flex: 1;"
                              onsubmit="return confirm('هل أنت متأكد من حذف هذه السيرة الذاتية؟')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger" style="width: 100%; justify-content: center; padding: 10px; font-size: 13px;">
                                🗑️ حذف
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        @if($cvs->hasPages())
            <div style="margin-top: 30px; display: flex; justify-content: center;">
                {{ $cvs->links() }}
            </div>
        @endif
    @else
        <div class="card" style="text-align: center; padding: 60px 30px;">
            <div style="font-size: 80px; margin-bottom: 20px;">📄</div>
            <h3 style="font-size: 24px; margin-bottom: 10px; color: #2d3748;">لا توجد سير ذاتية بعد</h3>
            <p style="color: #718096; margin-bottom: 30px;">ابدأ بإنشاء سيرتك الذاتية الأولى الآن!</p>
            <a href="{{ route('cv.create') }}" class="btn btn-primary">
                <span>➕</span>
                <span>إنشاء سيرة ذاتية جديدة</span>
            </a>
        </div>
    @endif
@endsection
