<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $resume->title }} - السيرة الذاتية</title>

    <meta name="description" content="السيرة الذاتية لـ {{ $resume->job_title ?? $resume->title }}">
    <meta property="og:title" content="{{ $resume->title }}">
    <meta property="og:description" content="{{ $resume->summary ?? 'السيرة الذاتية' }}">
    <meta property="og:type" content="profile">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        body {
            font-family: 'Cairo', sans-serif;
        }

        @media print {
            .no-print {
                display: none !important;
            }
        }
    </style>
</head>
<body class="bg-gray-50">
<!-- Header Bar -->
<div class="no-print bg-white shadow-sm border-b border-gray-200 sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
        <div class="flex items-center justify-between">
            <div class="flex items-center space-x-3 space-x-reverse">
                <div class="bg-blue-600 rounded-full p-2">
                    <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                </div>
                <div>
                    <h1 class="text-lg font-bold text-gray-900">{{ $resume->title }}</h1>
                    <p class="text-xs text-gray-500">{{ $resume->views_count }} مشاهدة</p>
                </div>
            </div>

            <div class="flex items-center space-x-2 space-x-reverse">
                <button onclick="window.print()" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 flex items-center space-x-2 space-x-reverse">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                    </svg>
                    <span>طباعة</span>
                </button>

                <button onclick="shareResume()" class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 flex items-center space-x-2 space-x-reverse">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"/>
                    </svg>
                    <span>مشاركة</span>
                </button>

                <a href="/" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">
                    إنشاء سيرتي
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Resume Content -->
<div class="container mx-auto py-8 px-4" style="max-width: 210mm;">
    <div class="bg-white shadow-xl rounded-lg overflow-hidden">
        @if($resume->template)
            <div class="p-8">
                @include($resume->template->blade_view, [
                    'resume' => $resume,
                    'personalInfo' => $resume->getPersonalInfo(),
                    'experiences' => $resume->getExperiences(),
                    'educations' => $resume->getEducations(),
                    'skills' => $resume->getSkills(),
                    'languages' => $resume->getLanguages(),
                    'certificates' => $resume->getCertificates(),
                    'withWatermark' => false,
                ])
            </div>
        @else
            <div class="p-12 text-center">
                <svg class="mx-auto h-16 w-16 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                <p class="mt-4 text-gray-600">السيرة الذاتية غير متاحة</p>
            </div>
        @endif
    </div>

    <!-- Footer -->
    <div class="no-print mt-8 text-center">
        <p class="text-sm text-gray-600">
            تم إنشاء هذه السيرة باستخدام
            <a href="/" class="text-blue-600 hover:text-blue-700 font-semibold">CV Maker Pro</a>
        </p>
        <p class="text-xs text-gray-500 mt-2">
            أنشئ سيرتك الذاتية الاحترافية في دقائق
        </p>
    </div>
</div>

<script>
    function shareResume() {
        if (navigator.share) {
            navigator.share({
                title: '{{ $resume->title }}',
                text: 'شاهد سيرتي الذاتية',
                url: window.location.href
            }).catch(err => console.log('Error sharing:', err));
        } else {
            // Fallback: Copy to clipboard
            navigator.clipboard.writeText(window.location.href).then(() => {
                alert('تم نسخ الرابط!');
            });
        }
    }
</script>
</body>
</html>
