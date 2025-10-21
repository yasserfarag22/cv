@extends('layouts.app')

@section('title', 'سيري الذاتية')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8 flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">سيري الذاتية</h1>
                <p class="text-gray-600 mt-2">إدارة جميع سيرك الذاتية</p>
            </div>

            @if(auth()->user()->canCreateResume())
                <a href="{{ route('resumes.create') }}" class="px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-semibold">
                    + إنشاء سيرة جديدة
                </a>
            @else
                <div class="text-center">
                    <p class="text-sm text-red-600 mb-2">لقد وصلت للحد الأقصى من السير الذاتية</p>
                    <a href="{{ route('subscription.plans') }}" class="px-6 py-3 bg-green-600 text-white rounded-lg hover:bg-green-700 font-semibold inline-block">
                        ترقية الخطة
                    </a>
                </div>
            @endif
        </div>

        <!-- Usage Stats -->
        @if(auth()->user()->hasActiveSubscription())
            <div class="mb-6 bg-blue-50 rounded-lg p-4 border border-blue-200">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-blue-900">خطتك: {{ auth()->user()->getPlanName() }}</p>
                        <p class="text-xs text-blue-700 mt-1">
                            استخدمت {{ auth()->user()->resumes()->count() }} من
                            @if(auth()->user()->activeSubscription->plan->limits['max_resumes'] >= 999999)
                                ∞ سيرة ذاتية
                            @else
                                {{ auth()->user()->activeSubscription->plan->limits['max_resumes'] }} سيرة ذاتية
                            @endif
                        </p>
                    </div>
                    <div class="text-left">
                        <div class="w-32 bg-blue-200 rounded-full h-2">
                            <div class="bg-blue-600 h-2 rounded-full" style="width: {{ auth()->user()->getResumeUsagePercentage() }}%"></div>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        @if($resumes->isEmpty())
            <!-- Empty State -->
            <div class="text-center py-16 bg-white rounded-lg shadow">
                <svg class="mx-auto h-24 w-24 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                <h3 class="mt-4 text-xl font-semibold text-gray-900">لا توجد سير ذاتية</h3>
                <p class="mt-2 text-gray-600">ابدأ رحلتك المهنية بإنشاء سيرتك الذاتية الأولى</p>
                <div class="mt-6">
                    <a href="{{ route('resumes.create') }}" class="inline-flex items-center px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-semibold">
                        <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                        إنشاء سيرة ذاتية
                    </a>
                </div>
            </div>
        @else
            <!-- Resumes Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($resumes as $resume)
                    <div class="bg-white rounded-lg shadow hover:shadow-lg transition-shadow overflow-hidden">
                        <!-- Preview Thumbnail -->
                        <div class="h-48 bg-gradient-to-br from-blue-500 to-purple-600 relative overflow-hidden">
                            <div class="absolute inset-0 bg-black bg-opacity-20 flex items-center justify-center">
                                <div class="text-center text-white">
                                    <svg class="w-16 h-16 mx-auto opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                    </svg>
                                    <p class="mt-2 text-sm font-medium">{{ $resume->template->name ?? 'بدون قالب' }}</p>
                                </div>
                            </div>

                            <!-- Badges -->
                            <div class="absolute top-3 left-3 flex items-center space-x-2 space-x-reverse">
                                @if($resume->is_public)
                                    <span class="px-2 py-1 bg-green-500 text-white text-xs rounded-full">عام</span>
                                @endif
                                @if($resume->isComplete())
                                    <span class="px-2 py-1 bg-blue-500 text-white text-xs rounded-full">مكتمل</span>
                                @endif
                            </div>
                        </div>

                        <!-- Content -->
                        <div class="p-4">
                            <h3 class="font-bold text-lg text-gray-900 truncate">{{ $resume->title }}</h3>
                            @if($resume->job_title)
                                <p class="text-sm text-gray-600 mt-1">{{ $resume->job_title }}</p>
                            @endif

                            <!-- Stats -->
                            <div class="flex items-center justify-between mt-3 text-sm text-gray-500">
                                <div class="flex items-center space-x-1 space-x-reverse">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                    </svg>
                                    <span>{{ $resume->views_count }}</span>
                                </div>
                                <div>
                                    {{ $resume->updated_at->diffForHumans() }}
                                </div>
                            </div>

                            <!-- Progress Bar -->
                            <div class="mt-3">
                                <div class="flex justify-between text-xs mb-1">
                                    <span class="text-gray-600">الاكتمال</span>
                                    <span class="font-semibold text-blue-600">{{ $resume->completion_percentage }}%</span>
                                </div>
                                <div class="w-full bg-gray-200 rounded-full h-1.5">
                                    <div class="bg-blue-600 h-1.5 rounded-full" style="width: {{ $resume->completion_percentage }}%"></div>
                                </div>
                            </div>

                            <!-- Actions -->
                            <div class="flex items-center space-x-2 space-x-reverse mt-4">
                                <a href="{{ route('resumes.edit', $resume) }}" class="flex-1 px-4 py-2 bg-blue-600 text-white text-sm text-center rounded-lg hover:bg-blue-700 font-medium">
                                    تعديل
                                </a>

                                <div x-data="{ open: false }" class="relative">
                                    <button @click="open = !open" class="px-3 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200">
                                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M10 6a2 2 0 110-4 2 2 0 010 4zM10 12a2 2 0 110-4 2 2 0 010 4zM10 18a2 2 0 110-4 2 2 0 010 4z"/>
                                        </svg>
                                    </button>

                                    <div x-show="open" @click.away="open = false" x-cloak class="absolute left-0 mt-2 w-48 bg-white rounded-lg shadow-lg z-10">
                                        <a href="{{ route('resumes.show', $resume) }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">معاينة</a>
                                        <form action="{{ route('resumes.duplicate', $resume) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="block w-full text-right px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">نسخ</button>
                                        </form>
                                        <form action="{{ route('resumes.destroy', $resume) }}" method="POST" onsubmit="return confirm('هل أنت متأكد؟')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="block w-full text-right px-4 py-2 text-sm text-red-600 hover:bg-red-50">حذف</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="mt-8">
                {{ $resumes->links() }}
            </div>
        @endif
    </div>
@endsection
