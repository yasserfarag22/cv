@extends('layouts.app')

@section('title', 'لوحة التحكم')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Welcome Section -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">مرحباً، {{ auth()->user()->name }}!</h1>
            <p class="text-gray-600 mt-2">إليك ملخص نشاطك</p>
        </div>

        <!-- Stats Grid -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm">إجمالي السير</p>
                        <p class="text-3xl font-bold text-gray-900">{{ $stats['total_resumes'] }}</p>
                    </div>
                    <div class="bg-blue-100 rounded-full p-3">
                        <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm">المشاهدات</p>
                        <p class="text-3xl font-bold text-gray-900">{{ $stats['total_views'] }}</p>
                    </div>
                    <div class="bg-green-100 rounded-full p-3">
                        <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                        </svg>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm">سير عامة</p>
                        <p class="text-3xl font-bold text-gray-900">{{ $stats['public_resumes'] }}</p>
                    </div>
                    <div class="bg-purple-100 rounded-full p-3">
                        <svg class="w-8 h-8 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm">سير مكتملة</p>
                        <p class="text-3xl font-bold text-gray-900">{{ $stats['completed_resumes'] }}</p>
                    </div>
                    <div class="bg-yellow-100 rounded-full p-3">
                        <svg class="w-8 h-8 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Main Content -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Usage Progress -->
                @if($subscription)
                    <div class="bg-white rounded-lg shadow p-6">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-lg font-semibold">استخدام الخطة</h3>
                            <span class="text-sm text-gray-500">{{ $subscription->plan->name }}</span>
                        </div>

                        <div class="space-y-4">
                            <div>
                                <div class="flex justify-between text-sm mb-2">
                                    <span>السير الذاتية</span>
                                    <span>{{ $limits['current_resumes'] }} / {{ $limits['unlimited'] ? '∞' : $limits['max_resumes'] }}</span>
                                </div>
                                <div class="w-full bg-gray-200 rounded-full h-2">
                                    <div class="bg-blue-600 h-2 rounded-full" style="width: {{ $limits['unlimited'] ? 0 : min($usagePercentage, 100) }}%"></div>
                                </div>
                            </div>
                        </div>

                        @if(!$limits['can_create'])
                            <div class="mt-4 p-4 bg-red-50 rounded-lg">
                                <p class="text-sm text-red-800">لقد وصلت للحد الأقصى من السير الذاتية.</p>
                                <a href="{{ route('subscription.plans') }}" class="text-sm text-red-600 font-semibold hover:text-red-700">
                                    قم بترقية خطتك →
                                </a>
                            </div>
                        @endif
                    </div>
                @endif

                <!-- Recent Resumes -->
                <div class="bg-white rounded-lg shadow">
                    <div class="p-6 border-b border-gray-200">
                        <div class="flex items-center justify-between">
                            <h3 class="text-lg font-semibold">سيري الذاتية الأخيرة</h3>
                            <a href="{{ route('resumes.index') }}" class="text-sm text-blue-600 hover:text-blue-700">
                                عرض الكل →
                            </a>
                        </div>
                    </div>

                    <div class="divide-y divide-gray-200">
                        @forelse($resumes as $resume)
                            <div class="p-6 hover:bg-gray-50">
                                <div class="flex items-center justify-between">
                                    <div class="flex-1">
                                        <h4 class="font-semibold text-gray-900">{{ $resume->title }}</h4>
                                        <p class="text-sm text-gray-500 mt-1">
                                            {{ $resume->template->name }} • تم التحديث {{ $resume->updated_at ?? '4' }}
                                        </p>
                                    </div>
                                    <div class="flex items-center space-x-2 space-x-reverse">
                                        <a href="{{ route('resumes.edit', $resume) }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                                            تعديل
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="p-12 text-center">
                                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                                <h3 class="mt-2 text-sm font-medium text-gray-900">لا توجد سير ذاتية</h3>
                                <p class="mt-1 text-sm text-gray-500">ابدأ بإنشاء سيرتك الذاتية الأولى</p>
                                <div class="mt-6">
                                    <a href="{{ route('resumes.create') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                                        إنشاء سيرة ذاتية
                                    </a>
                                </div>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="space-y-6">
                <!-- Quick Actions -->
                <div class="bg-white rounded-lg shadow p-6">
                    <h3 class="text-lg font-semibold mb-4">إجراءات سريعة</h3>
                    <div class="space-y-3">
                        <a href="{{ route('resumes.create') }}" class="flex items-center p-3 bg-blue-50 rounded-lg hover:bg-blue-100">
                            <svg class="w-5 h-5 text-blue-600 ml-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                            </svg>
                            <span class="text-sm font-medium text-blue-900">إنشاء سيرة جديدة</span>
                        </a>

                        <a href="{{ route('templates.index') }}" class="flex items-center p-3 bg-gray-50 rounded-lg hover:bg-gray-100">
                            <svg class="w-5 h-5 text-gray-600 ml-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 5a1 1 0 011-1h14a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM4 13a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H5a1 1 0 01-1-1v-6zM16 13a1 1 0 011-1h2a1 1 0 011 1v6a1 1 0 01-1 1h-2a1 1 0 01-1-1v-6z"/>
                            </svg>
                            <span class="text-sm font-medium text-gray-900">تصفح القوالب</span>
                        </a>
                    </div>
                </div>

                <!-- Popular Templates -->
                <div class="bg-white rounded-lg shadow p-6">
                    <h3 class="text-lg font-semibold mb-4">قوالب شائعة</h3>
                    <div class="space-y-3">
                        @foreach($popularTemplates as $template)
                            <a href="{{ route('templates.show', $template) }}" class="block group">
                                <div class="flex items-center space-x-3 space-x-reverse">
                                    <img src="{{ $template->thumbnail_url }}" alt="{{ $template->name }}" class="w-16 h-20 object-cover rounded">
                                    <div class="flex-1">
                                        <p class="text-sm font-medium text-gray-900 group-hover:text-blue-600">{{ $template->name }}</p>
                                        <p class="text-xs text-gray-500">{{ $template->downloads_count }} تحميل</p>
                                    </div>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
