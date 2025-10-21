@extends('layouts.app')

@section('title', $template->name)

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Back Button -->
        <div class="mb-6">
            <a href="{{ route('templates.index') }}" class="inline-flex items-center text-gray-600 hover:text-gray-900">
                <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
                رجوع للقوالب
            </a>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Template Preview -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-lg shadow-lg overflow-hidden sticky top-4">
                    <div class="p-4 border-b border-gray-200 flex items-center justify-between">
                        <h2 class="text-lg font-semibold">معاينة القالب</h2>
                        <a href="{{ route('templates.preview', $template) }}" target="_blank" class="text-sm text-blue-600 hover:text-blue-700">
                            معاينة بحجم كامل →
                        </a>
                    </div>

                    <div class="p-8 bg-gray-50">
                        <div class="bg-white shadow-lg rounded-lg overflow-hidden" style="transform: scale(0.85); transform-origin: top;">
                            <img src="{{ $template->thumbnail_url }}" alt="{{ $template->name }}" class="w-full h-auto">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Template Info -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-lg shadow-lg p-6 sticky top-4">
                    <div class="mb-6">
                        <div class="flex items-center justify-between mb-2">
                            <h1 class="text-2xl font-bold text-gray-900">{{ $template->name }}</h1>
                            @if($template->is_premium)
                                <span class="px-3 py-1 bg-yellow-100 text-yellow-800 text-xs font-semibold rounded-full">Premium</span>
                            @else
                                <span class="px-3 py-1 bg-green-100 text-green-800 text-xs font-semibold rounded-full">مجاني</span>
                            @endif
                        </div>

                        <div class="flex items-center text-sm text-gray-600 space-x-4 space-x-reverse">
                        <span class="flex items-center">
                            <svg class="w-4 h-4 ml-1" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9 2a1 1 0 000 2h2a1 1 0 100-2H9z"/>
                                <path fill-rule="evenodd" d="M4 5a2 2 0 012-2 3 3 0 003 3h2a3 3 0 003-3 2 2 0 012 2v11a2 2 0 01-2 2H6a2 2 0 01-2-2V5zm3 4a1 1 0 000 2h.01a1 1 0 100-2H7zm3 0a1 1 0 000 2h3a1 1 0 100-2h-3zm-3 4a1 1 0 100 2h.01a1 1 0 100-2H7zm3 0a1 1 0 100 2h3a1 1 0 100-2h-3z"/>
                            </svg>
                            {{ $template->category_label }}
                        </span>
                            <span class="flex items-center">
                            <svg class="w-4 h-4 ml-1" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M10 12a2 2 0 100-4 2 2 0 000 4z"/>
                                <path fill-rule="evenodd" d="M.458 10C1.732 5.943 5.522 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0 11-8 0 4 4 0 018 0z"/>
                            </svg>
                            {{ $template->downloads_count }} تحميل
                        </span>
                        </div>
                    </div>

                    @if($template->description)
                        <div class="mb-6">
                            <p class="text-gray-600 text-sm leading-relaxed">{{ $template->description }}</p>
                        </div>
                    @endif

                    <!-- Apply to Resume -->
                    @auth
                        @if($userResumes->isNotEmpty())
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 mb-2">تطبيق على سيرة ذاتية</label>
                                <form action="{{ route('templates.apply', $template) }}" method="POST" x-data>
                                    @csrf
                                    <select name="resume_id" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 mb-3">
                                        <option value="">اختر سيرة ذاتية</option>
                                        @foreach($userResumes as $resume)
                                            <option value="{{ $resume->id }}">{{ $resume->title }}</option>
                                        @endforeach
                                    </select>
                                    <button type="submit" class="w-full px-4 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-semibold">
                                        تطبيق القالب
                                    </button>
                                </form>
                            </div>
                        @else
                            <a href="{{ route('resumes.create') }}" class="block w-full px-4 py-3 bg-blue-600 text-white text-center rounded-lg hover:bg-blue-700 font-semibold mb-4">
                                إنشاء سيرة جديدة بهذا القالب
                            </a>
                        @endif
                    @else
                        <a href="{{ route('register') }}" class="block w-full px-4 py-3 bg-blue-600 text-white text-center rounded-lg hover:bg-blue-700 font-semibold mb-4">
                            سجل الآن واستخدم هذا القالب
                        </a>
                    @endauth

                    <!-- Template Features -->
                    <div class="border-t border-gray-200 pt-4">
                        <h3 class="text-sm font-semibold text-gray-900 mb-3">مميزات القالب</h3>
                        <ul class="space-y-2">
                            <li class="flex items-center text-sm text-gray-600">
                                <svg class="w-4 h-4 text-green-500 ml-2" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"/>
                                </svg>
                                تصميم احترافي وعصري
                            </li>
                            <li class="flex items-center text-sm text-gray-600">
                                <svg class="w-4 h-4 text-green-500 ml-2" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"/>
                                </svg>
                                قابل للتخصيص بالكامل
                            </li>
                            <li class="flex items-center text-sm text-gray-600">
                                <svg class="w-4 h-4 text-green-500 ml-2" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"/>
                                </svg>
                                جاهز للطباعة والتصدير
                            </li>
                            <li class="flex items-center text-sm text-gray-600">
                                <svg class="w-4 h-4 text-green-500 ml-2" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"/>
                                </svg>
                                متوافق مع ATS
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- Similar Templates -->
        @if($similarTemplates->isNotEmpty())
            <div class="mt-12">
                <h2 class="text-2xl font-bold text-gray-900 mb-6">قوالب مشابهة</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach($similarTemplates as $similar)
                        <a href="{{ route('templates.show', $similar) }}" class="group">
                            <div class="bg-white rounded-lg shadow hover:shadow-lg transition-shadow overflow-hidden">
                                <img src="{{ $template->thumbnail_url }}" alt="{{ $similar->name }}" class="w-full h-48 object-cover">
                                <div class="p-4">
                                    <h3 class="font-semibold text-gray-900 group-hover:text-blue-600">{{ $similar->name }}</h3>
                                    <div class="flex items-center justify-between mt-2">
                                        <span class="text-xs text-gray-500">{{ $similar->downloads_count }} تحميل</span>
                                        @if($similar->is_premium)
                                            <span class="px-2 py-1 bg-yellow-100 text-yellow-800 text-xs rounded-full">Premium</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
@endsection
