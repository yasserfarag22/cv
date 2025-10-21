@extends('layouts.app')

@section('title', $resume->title)

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-6 flex items-center justify-between">
            <div class="flex items-center space-x-3 space-x-reverse">
                <a href="{{ route('resumes.index') }}" class="text-gray-600 hover:text-gray-900">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                </a>
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">{{ $resume->title }}</h1>
                    <p class="text-sm text-gray-500 mt-1">آخر تحديث: {{ $resume->updated_at->diffForHumans() }}</p>
                </div>
            </div>

            <div class="flex items-center space-x-3 space-x-reverse">
                <a href="{{ route('resumes.edit', $resume) }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                    تعديل
                </a>

                <div x-data="{ open: false }" class="relative">
                    <button @click="open = !open" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">
                        تصدير
                    </button>
                    <div x-show="open" @click.away="open = false" x-cloak class="absolute left-0 mt-2 w-48 bg-white rounded-lg shadow-lg z-10 border border-gray-200">
                        <a href="{{ route('export.pdf', $resume) }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                            <svg class="w-4 h-4 inline ml-2" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4z"/>
                            </svg>
                            تصدير PDF
                        </a>
                        @if(auth()->user()->canExportAs('word'))
                            <a href="{{ route('export.word', $resume) }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                <svg class="w-4 h-4 inline ml-2" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4z"/>
                                </svg>
                                تصدير Word
                            </a>
                        @endif
                        @if(auth()->user()->canExportAs('html'))
                            <a href="{{ route('export.html', $resume) }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                <svg class="w-4 h-4 inline ml-2" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4z"/>
                                </svg>
                                تصدير HTML
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
            <div class="bg-white rounded-lg shadow p-4">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-600">المشاهدات</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $stats['views_count'] }}</p>
                    </div>
                    <div class="bg-blue-100 rounded-full p-3">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-4">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-600">الأقسام</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $stats['total_sections'] }}</p>
                    </div>
                    <div class="bg-green-100 rounded-full p-3">
                        <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-4">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-600">الاكتمال</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $stats['completion_percentage'] }}%</p>
                    </div>
                    <div class="bg-purple-100 rounded-full p-3">
                        <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-4">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-600">الحالة</p>
                        <p class="text-lg font-bold {{ $resume->is_public ? 'text-green-600' : 'text-gray-600' }}">
                            {{ $resume->is_public ? 'عام' : 'خاص' }}
                        </p>
                    </div>
                    <div class="{{ $resume->is_public ? 'bg-green-100' : 'bg-gray-100' }} rounded-full p-3">
                        <svg class="w-6 h-6 {{ $resume->is_public ? 'text-green-600' : 'text-gray-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- Preview -->
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="p-6 border-b border-gray-200">
                <div class="flex items-center justify-between">
                    <h2 class="text-lg font-semibold text-gray-900">معاينة السيرة الذاتية</h2>

                    <div class="flex items-center space-x-2 space-x-reverse">
                        <form action="{{ route('resumes.toggle-public', $resume) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="px-4 py-2 {{ $resume->is_public ? 'bg-red-100 text-red-700 hover:bg-red-200' : 'bg-green-100 text-green-700 hover:bg-green-200' }} rounded-lg text-sm font-medium">
                                {{ $resume->is_public ? 'إلغاء النشر' : 'نشر' }}
                            </button>
                        </form>

                        @if($resume->is_public)
                            <button onclick="copyToClipboard('{{ $resume->public_url }}')" class="px-4 py-2 bg-blue-100 text-blue-700 hover:bg-blue-200 rounded-lg text-sm font-medium">
                                نسخ الرابط
                            </button>
                        @endif
                    </div>
                </div>
            </div>

            <div class="p-8 bg-gray-50">
                <div class="max-w-4xl mx-auto bg-white shadow-lg rounded-lg overflow-hidden" style="transform: scale(0.9);">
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
                        <div class="text-center py-12">
                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                            <p class="mt-2 text-sm text-gray-500">لم يتم اختيار قالب</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            function copyToClipboard(text) {
                navigator.clipboard.writeText(text).then(() => {
                    alert('تم نسخ الرابط!');
                });
            }
        </script>
    @endpush
@endsection
