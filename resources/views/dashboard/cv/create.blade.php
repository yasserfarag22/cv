@extends('layouts.dashboard')

@section('title', 'إنشاء سيرة ذاتية جديدة')

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">إنشاء سيرة ذاتية جديدة</h1>
            <p class="page-subtitle">اختر القالب المناسب لك وابدأ في بناء سيرتك الذاتية</p>
        </div>
    </div>

    <form method="POST" action="{{ route('cv.store') }}">
        @csrf

        <div class="card">
            <h2 class="card-header">معلومات السيرة الذاتية</h2>

            <div class="form-group">
                <label class="form-label">عنوان السيرة الذاتية *</label>
                <input type="text" name="title" class="form-control"
                       placeholder="مثال: مطور Full Stack - 2025"
                       value="{{ old('title') }}" required>
                <small style="color: #718096; display: block; margin-top: 5px;">
                    اختر عنواناً يساعدك على التمييز بين سيرك الذاتية المختلفة
                </small>
            </div>
        </div>

        <div class="card">
            <h2 class="card-header">اختر القالب</h2>
            <p style="color: #718096; margin-bottom: 25px;">
                💡 نوصي بشدة باستخدام قالب ATS-Friendly للتقديم في الشركات الكبرى
            </p>

            <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 20px;">
                @foreach($templates as $template)
                    <label class="template-card" style="cursor: pointer; position: relative;">
                        <input type="radio" name="template_id" value="{{ $template->id }}"
                               {{ $loop->first ? 'checked' : '' }}
                               style="position: absolute; opacity: 0;">

                        <div class="template-preview" style="border: 3px solid #e2e8f0; border-radius: 12px; padding: 20px; transition: all 0.3s; background: white;">
                            <!-- Template Preview Image Placeholder -->
                            <div style="width: 100%; height: 200px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 8px; display: flex; align-items: center; justify-content: center; margin-bottom: 15px;">
                                <span style="font-size: 48px; color: white;">📄</span>
                            </div>

                            <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 10px;">
                                <h3 style="font-size: 18px; font-weight: bold; color: #2d3748;">
                                    {{ $template->name }}
                                </h3>
                                @if($template->is_ats_friendly)
                                    <span style="background: #48bb78; color: white; padding: 4px 10px; border-radius: 12px; font-size: 11px; font-weight: bold;">
                                ⭐ ATS
                            </span>
                                @endif
                            </div>

                            <p style="color: #718096; font-size: 14px; line-height: 1.5; margin-bottom: 15px;">
                                {{ $template->description }}
                            </p>

                            <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                        <span style="background: #e2e8f0; color: #4a5568; padding: 4px 12px; border-radius: 12px; font-size: 12px;">
                            {{ ucfirst($template->category) }}
                        </span>
                                @if($template->is_premium)
                                    <span style="background: #fef5e7; color: #d68910; padding: 4px 12px; border-radius: 12px; font-size: 12px;">
                                👑 Premium
                            </span>
                                @endif
                            </div>
                        </div>
                    </label>
                @endforeach
            </div>
        </div>

        <div style="display: flex; gap: 15px; justify-content: flex-end;">
            <a href="{{ route('cv.index') }}" class="btn btn-secondary">
                إلغاء
            </a>
            <button type="submit" class="btn btn-primary">
                <span>➕</span>
                <span>إنشاء السيرة الذاتية</span>
            </button>
        </div>
    </form>

    <style>
        .template-card input[type="radio"]:checked + .template-preview {
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
            transform: scale(1.02);
        }

        .template-card:hover .template-preview {
            border-color: #cbd5e0;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
    </style>
@endsection
