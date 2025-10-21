@extends('layouts.app')

@section('title', 'إنشاء سيرة ذاتية جديدة')

@section('content')
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Header -->
        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold text-gray-900 mb-2">إنشاء سيرة ذاتية جديدة</h1>
            <p class="text-gray-600">اختر قالباً وابدأ في بناء سيرتك الذاتية الاحترافية</p>
        </div>

        <!-- Usage Stats -->
        <div class="mb-8 bg-blue-50 rounded-lg p-4 border border-blue-200">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-3 space-x-reverse">
                    <div class="bg-blue-100 rounded-full p-2">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-blue-900">
                            السير الذاتية المتاحة:
                            <span class="font-bold">{{ $remainingResumes }}</span>
                            @if($remainingResumes < 999999)
                                من إجمالي
                                @if(auth()->user()->hasActiveSubscription())
                                    {{ auth()->user()->activeSubscription->plan->limits['max_resumes'] }}
                                @else
                                    1
                                @endif
                            @else
                                (غير محدود)
                            @endif
                        </p>
                        @if($usagePercentage > 0 && $usagePercentage < 100)
                            <div class="w-48 bg-blue-200 rounded-full h-1.5 mt-1">
                                <div class="bg-blue-600 h-1.5 rounded-full transition-all" style="width: {{ $usagePercentage }}%"></div>
                            </div>
                        @endif
                    </div>
                </div>

                @if($remainingResumes <= 0)
                    <a href="{{ route('subscription.plans') }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 text-sm font-medium">
                        ترقية الخطة
                    </a>
                @endif
            </div>
        </div>

        <!-- Create Form -->
        <div class="bg-white rounded-lg shadow-lg overflow-hidden">
            <form action="{{ route('resumes.store') }}" method="POST" x-data="createResumeForm()">
                @csrf

                <!-- Step 1: Basic Info -->
                <div class="p-6 border-b border-gray-200">
                    <h2 class="text-xl font-semibold text-gray-900 mb-6">معلومات السيرة الذاتية</h2>

                    <!-- Title -->
                    <div class="mb-6">
                        <label for="title" class="block text-sm font-medium text-gray-700 mb-2">
                            عنوان السيرة الذاتية <span class="text-red-500">*</span>
                        </label>
                        <input
                            type="text"
                            name="title"
                            id="title"
                            required
                            value="{{ old('title') }}"
                            placeholder="مثال: سيرتي الذاتية - مطور ويب"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                        >
                        @error('title')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                        <p class="mt-1 text-xs text-gray-500">هذا العنوان لن يظهر في السيرة، هو فقط لتنظيم سيرك الذاتية</p>
                    </div>

                    <!-- Job Title -->
                    <div class="mb-6">
                        <label for="job_title" class="block text-sm font-medium text-gray-700 mb-2">
                            المسمى الوظيفي (اختياري)
                        </label>
                        <input
                            type="text"
                            name="job_title"
                            id="job_title"
                            value="{{ old('job_title') }}"
                            placeholder="مثال: مطور Full Stack"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                        >
                        @error('job_title')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Summary -->
                    <div class="mb-6">
                        <label for="summary" class="block text-sm font-medium text-gray-700 mb-2">
                            نبذة تعريفية (اختياري)
                        </label>
                        <textarea
                            name="summary"
                            id="summary"
                            rows="4"
                            placeholder="نبذة مختصرة عن خبراتك ومهاراتك..."
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                        >{{ old('summary') }}</textarea>
                        @error('summary')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Step 2: Choose Template -->
                <div class="p-6">
                    <h2 class="text-xl font-semibold text-gray-900 mb-2">اختر قالباً</h2>
                    <p class="text-sm text-gray-600 mb-6">يمكنك تغيير القالب لاحقاً في أي وقت</p>

                    @error('template_id')
                    <div class="mb-4 p-4 bg-red-50 border border-red-200 rounded-lg">
                        <p class="text-sm text-red-600">{{ $message }}</p>
                    </div>
                    @enderror

                    <!-- Filter Tabs -->
                    <div class="mb-6 border-b border-gray-200">
                        <nav class="flex space-x-4 space-x-reverse" x-data="{ activeTab: 'all' }">
                            <button
                                type="button"
                                @click="activeTab = 'all'; filterTemplates('all')"
                                :class="activeTab === 'all' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700'"
                                class="py-2 px-1 border-b-2 font-medium text-sm transition-colors"
                            >
                                الكل
                            </button>
                            <button
                                type="button"
                                @click="activeTab = 'classic'; filterTemplates('classic')"
                                :class="activeTab === 'classic' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700'"
                                class="py-2 px-1 border-b-2 font-medium text-sm transition-colors"
                            >
                                كلاسيكي
                            </button>
                            <button
                                type="button"
                                @click="activeTab = 'modern'; filterTemplates('modern')"
                                :class="activeTab === 'modern' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700'"
                                class="py-2 px-1 border-b-2 font-medium text-sm transition-colors"
                            >
                                عصري
                            </button>
                            <button
                                type="button"
                                @click="activeTab = 'creative'; filterTemplates('creative')"
                                :class="activeTab === 'creative' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700'"
                                class="py-2 px-1 border-b-2 font-medium text-sm transition-colors"
                            >
                                إبداعي
                            </button>
                            <button
                                type="button"
                                @click="activeTab = 'ats'; filterTemplates('ats')"
                                :class="activeTab === 'ats' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700'"
                                class="py-2 px-1 border-b-2 font-medium text-sm transition-colors"
                            >
                                متوافق ATS
                            </button>
                        </nav>
                    </div>

                    <!-- Templates Grid -->
                    <div class="grid grid-cols-2 md:grid-cols-3 gap-4" x-ref="templatesGrid">
                        @foreach($templates as $template)
                            <label
                                class="template-card relative cursor-pointer group"
                                data-category="{{ $template->category }}"
                            >
                                <input
                                    type="radio"
                                    name="template_id"
                                    value="{{ $template->id }}"
                                    required
                                    class="sr-only peer"
                                    {{ old('template_id') == $template->id ? 'checked' : '' }}
                                >

                                <div class="relative rounded-lg overflow-hidden border-2 border-gray-200 peer-checked:border-blue-500 peer-checked:ring-2 peer-checked:ring-blue-500 transition-all hover:shadow-lg">
                                    <!-- Template Preview -->
                                    <div class="aspect-[3/4] bg-gradient-to-br from-gray-100 to-gray-200">
                                        @if($template->thumbnail)
                                            <img src="{{ asset($template->thumbnail) }}" alt="{{ $template->name }}" class="w-full h-full object-cover">
                                        @else
                                            <div class="w-full h-full flex items-center justify-center">
                                                <svg class="w-16 h-16 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                                </svg>
                                            </div>
                                        @endif
                                    </div>

                                    <!-- Selected Checkmark -->
                                    <div class="absolute top-2 left-2 hidden peer-checked:block">
                                        <div class="bg-blue-500 text-white rounded-full p-1">
                                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                            </svg>
                                        </div>
                                    </div>

                                    <!-- Premium Badge -->
                                    @if($template->is_premium)
                                        <div class="absolute top-2 right-2">
                                        <span class="px-2 py-1 bg-yellow-400 text-yellow-900 text-xs font-semibold rounded-full">
                                            Premium
                                        </span>
                                        </div>
                                    @endif

                                    <!-- Template Info -->
                                    <div class="p-3 bg-white">
                                        <h3 class="font-semibold text-sm text-gray-900 truncate">{{ $template->name }}</h3>
                                        <p class="text-xs text-gray-500 mt-1">{{ $template->category }}</p>
                                    </div>

                                    <!-- Hover Preview Button -->
                                    <div class="absolute inset-0 bg-black bg-opacity-50 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                                        <a
                                            href="{{ route('templates.preview', $template) }}"
                                            target="_blank"
                                            onclick="event.stopPropagation()"
                                            class="px-4 py-2 bg-white text-gray-900 rounded-lg text-sm font-medium hover:bg-gray-100"
                                        >
                                            معاينة
                                        </a>
                                    </div>
                                </div>
                            </label>
                        @endforeach
                    </div>

                    @if($templates->isEmpty())
                        <div class="text-center py-12">
                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                            <p class="mt-2 text-sm text-gray-500">لا توجد قوالب متاحة حالياً</p>
                        </div>
                    @endif
                </div>

                <!-- Actions -->
                <div class="p-6 bg-gray-50 border-t border-gray-200 flex items-center justify-between">
                    <a href="{{ route('resumes.index') }}" class="px-6 py-3 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-100 font-medium">
                        إلغاء
                    </a>

                    <button
                        type="submit"
                        class="px-8 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-semibold transition-colors disabled:opacity-50 disabled:cursor-not-allowed"
                    >
                        إنشاء السيرة الذاتية
                    </button>
                </div>
            </form>
        </div>

        <!-- Help Text -->
        <div class="mt-6 text-center text-sm text-gray-500">
            <p>بعد الإنشاء، يمكنك إضافة خبراتك ومهاراتك وتخصيص سيرتك الذاتية بالكامل</p>
        </div>
    </div>

    @push('scripts')
        <script>
            function createResumeForm() {
                return {
                    selectedTemplate: {{ old('template_id') ? 'true' : 'false' }},

                    filterTemplates(category) {
                        const cards = document.querySelectorAll('.template-card');

                        cards.forEach(card => {
                            if (category === 'all' || card.dataset.category === category) {
                                card.style.display = 'block';
                            } else {
                                card.style.display = 'none';
                            }
                        });
                    }
                }
            }

            // Mark selected template on load
            document.addEventListener('DOMContentLoaded', function() {
                const radios = document.querySelectorAll('input[name="template_id"]');
                radios.forEach(radio => {
                    radio.addEventListener('change', function() {
                        document.querySelector('[x-data]').__x.$data.selectedTemplate = true;
                    });
                });
            });
        </script>
    @endpush
@endsection
