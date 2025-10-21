<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>معاينة {{ $template->name }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700;900&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            font-family: 'Cairo', sans-serif;
        }
        @media print {
            .no-print {
                display: none !important;
            }
            body {
                print-color-adjust: exact;
                -webkit-print-color-adjust: exact;
            }
        }
    </style>
</head>
<body class="bg-gray-100">
<!-- Header Actions -->
<div class="no-print bg-white shadow-md sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
        <div class="flex items-center justify-between">
            <div class="flex items-center space-x-4 space-x-reverse">
                <a href="{{ route('templates.show', $template) }}" class="text-gray-600 hover:text-gray-900 transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </a>
                <h1 class="text-lg font-bold text-gray-900">معاينة: {{ $template->name }}</h1>
            </div>

            <div class="flex items-center space-x-3 space-x-reverse">
                <button onclick="window.print()"
                        class="px-4 py-2 bg-gray-100 text-gray-900 rounded-lg font-medium hover:bg-gray-200 transition-colors flex items-center space-x-2 space-x-reverse">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                    </svg>
                    <span>طباعة</span>
                </button>
                <a href="{{ route('templates.show', $template) }}"
                   class="px-6 py-2 bg-gradient-to-r from-purple-600 to-pink-600 text-white rounded-lg font-bold hover:from-purple-700 hover:to-pink-700 transition-all">
                    استخدام القالب
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Preview Content -->
<div class="max-w-4xl mx-auto px-4 py-8">
    <div class="bg-white rounded-lg shadow-2xl overflow-hidden" style="aspect-ratio: 210/297;">
        @include('templates.default', [
            'resume' => (object)[
                'title' => 'سيرة ذاتية تجريبية',
                'job_title' => $sampleData['personal_info']['job_title'] ?? 'مطور Full Stack',
                'summary' => $sampleData['summary'],
                'template' => $template,
            ],
            'personalInfo' => (object)$sampleData['personal_info'],
            'experiences' => collect($sampleData['experiences'])->map(fn($exp) => (object)$exp),
            'educations' => collect($sampleData['educations'])->map(fn($edu) => (object)$edu),
            'skills' => collect($sampleData['skills'])->map(fn($skill) => (object)$skill),
            'languages' => collect($sampleData['languages'])->map(fn($lang) => (object)$lang),
            'certificates' => collect($sampleData['certificates'])->map(fn($cert) => (object)$cert),
            'withWatermark' => true,
        ])
    </div>

    <div class="no-print mt-6 text-center">
        <p class="text-gray-600 text-sm">
            هذه معاينة تجريبية. يمكنك استخدام هذا القالب لإنشاء سيرتك الذاتية الحقيقية.
        </p>
    </div>
</div>
</body>
</html>
