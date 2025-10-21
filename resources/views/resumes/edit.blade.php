@extends('layouts.app')

@section('title', 'تعديل السيرة الذاتية')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/resume-custom.css') }}">
    <style>
        [x-cloak] { display: none !important; }
    </style>
@endpush

@section('content')
    <div class="min-h-screen bg-gradient-to-br from-gray-50 to-gray-100 py-4 md:py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Mobile Header -->
            <div class="lg:hidden mb-4">
                <button onclick="history.back()" class="flex items-center text-gray-600 hover:text-gray-900 mb-4">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                    <span class="mr-2">رجوع</span>
                </button>
                <h1 class="text-xl font-bold text-gray-900">{{ $resume->title }}</h1>
                <p class="text-sm text-gray-500 mt-1">آخر تحديث: {{ $resume->updated_at->diffForHumans() }}</p>
            </div>

            <!-- Desktop Header -->
            <div class="hidden lg:flex items-center justify-between mb-6">
                <div class="flex items-center space-x-4 space-x-reverse">
                    <button onclick="history.back()" class="text-gray-600 hover:text-gray-900 transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                        </svg>
                    </button>
                    <div>
                        <h1 class="text-2xl md:text-3xl font-bold text-gray-900">{{ $resume->title }}</h1>
                        <p class="text-sm text-gray-500 mt-1">آخر تحديث: {{ $resume->updated_at->diffForHumans() }}</p>
                    </div>
                </div>

                <div class="flex items-center space-x-3 space-x-reverse">
                    <!-- Preview Button -->
                    <a href="{{ route('resumes.preview', $resume) }}" target="_blank"
                       class="hidden md:flex items-center space-x-2 space-x-reverse px-4 py-2 bg-white border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 shadow-sm transition-all">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                        </svg>
                        <span>معاينة</span>
                    </a>

                    <!-- Export Dropdown -->
                    <div x-data="{ open: false }" class="relative">
                        <button @click="open = !open"
                                class="flex items-center space-x-2 space-x-reverse px-4 py-2 bg-gradient-to-r from-green-600 to-green-700 text-white rounded-lg hover:from-green-700 hover:to-green-800 shadow-md transition-all">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                            </svg>
                            <span class="hidden md:inline">تصدير</span>
                        </button>
                        <div x-show="open" @click.away="open = false" x-cloak
                             class="absolute left-0 mt-2 w-48 bg-white rounded-lg shadow-xl z-10 border border-gray-200 overflow-hidden">
                            <a href="{{ route('export.pdf', $resume) }}"
                               class="flex items-center space-x-3 space-x-reverse px-4 py-3 text-sm text-gray-700 hover:bg-gray-50 transition-colors">
                                <svg class="w-4 h-4 text-red-600" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4z" clip-rule="evenodd"/>
                                </svg>
                                <span>تصدير PDF</span>
                            </a>
                            @if(auth()->user()->canExportAs('word'))
                                <a href="{{ route('export.word', $resume) }}"
                                   class="flex items-center space-x-3 space-x-reverse px-4 py-3 text-sm text-gray-700 hover:bg-gray-50 transition-colors border-t border-gray-100">
                                    <svg class="w-4 h-4 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4z" clip-rule="evenodd"/>
                                    </svg>
                                    <span>تصدير Word</span>
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Completion Progress -->
            <div class="mb-6 bg-white rounded-xl shadow-sm p-4 md:p-6 fade-in">
                <div class="flex items-center justify-between mb-3">
                    <div class="flex items-center space-x-3 space-x-reverse">
                        <div class="bg-blue-100 rounded-full p-2">
                            <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <div>
                            <span class="text-sm font-semibold text-gray-700">اكتمال السيرة الذاتية</span>
                            @if($resume->completion_percentage >= 80)
                                <span class="mr-2 px-2 py-0.5 bg-green-100 text-green-700 text-xs rounded-full font-medium">مكتملة</span>
                            @elseif($resume->completion_percentage >= 50)
                                <span class="mr-2 px-2 py-0.5 bg-yellow-100 text-yellow-700 text-xs rounded-full font-medium">قيد الإنجاز</span>
                            @else
                                <span class="mr-2 px-2 py-0.5 bg-gray-100 text-gray-700 text-xs rounded-full font-medium">ابدأ الآن</span>
                            @endif
                        </div>
                    </div>
                    <span class="text-lg md:text-xl font-bold text-blue-600">{{ $resume->completion_percentage }}%</span>
                </div>
                <div class="w-full bg-gray-200 rounded-full h-3 overflow-hidden">
                    <div class="bg-gradient-to-r from-blue-500 to-blue-600 h-3 rounded-full transition-all duration-1000 ease-out progress-bar"
                         style="--progress-width: {{ $resume->completion_percentage }}%; width: {{ $resume->completion_percentage }}%"></div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 md:gap-6">
                <!-- Sidebar -->
                <div class="lg:col-span-1 space-y-4">
                    <!-- Basic Info Card -->
                    <div class="bg-white rounded-xl shadow-sm overflow-hidden sticky top-4 fade-in">
                        <div class="bg-gradient-to-r from-blue-600 to-blue-700 px-4 py-3">
                            <h3 class="text-white font-semibold flex items-center">
                                <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                                معلومات أساسية
                            </h3>
                        </div>

                        <form action="{{ route('resumes.update', $resume) }}" method="POST" id="basicInfoForm" class="p-4 space-y-4">
                            @csrf
                            @method('PUT')

                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">عنوان السيرة</label>
                                <input type="text" name="title" value="{{ $resume->title }}"
                                       class="w-full px-3 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm transition-all"
                                       onchange="autoSave(this.form)">
                            </div>

                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">المسمى الوظيفي</label>
                                <input type="text" name="job_title" value="{{ $resume->job_title }}"
                                       placeholder="مثال: مطور Full Stack"
                                       class="w-full px-3 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm transition-all"
                                       onchange="autoSave(this.form)">
                            </div>

                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">القالب</label>
                                <select name="template_id"
                                        class="w-full px-3 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm transition-all"
                                        onchange="this.form.submit()">
                                    @foreach($templates as $template)
                                        <option value="{{ $template->id }}" {{ $resume->template_id == $template->id ? 'selected' : '' }}>
                                            {{ $template->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </form>
                    </div>

                    <!-- Sections Manager Card -->
                    <div class="bg-white rounded-xl shadow-sm overflow-hidden fade-in" style="animation-delay: 0.1s;">
                        <div class="bg-gradient-to-r from-purple-600 to-purple-700 px-4 py-3">
                            <div class="flex items-center justify-between">
                                <h3 class="text-white font-semibold flex items-center">
                                    <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/>
                                    </svg>
                                    أقسام السيرة
                                </h3>
                                <span class="text-white text-xs bg-white bg-opacity-20 px-2 py-1 rounded-full">
                                    {{ $stats['visible_sections'] }}/{{ $stats['total_sections'] }}
                                </span>
                            </div>
                        </div>

                        <div class="p-4 max-h-96 overflow-y-auto">
                            @livewire('resume-sections-manager', ['resume' => $resume])
                        </div>

                        <div class="p-4 border-t border-gray-200 bg-gray-50">
                            @livewire('add-section-modal', ['resume' => $resume])
                        </div>
                    </div>

                    <!-- Mobile Action Buttons -->
                    <div class="lg:hidden grid grid-cols-2 gap-3">
                        <a href="{{ route('resumes.preview', $resume) }}" target="_blank"
                           class="flex items-center justify-center space-x-2 space-x-reverse px-4 py-3 bg-white border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 shadow-sm transition-all">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            <span class="text-sm">معاينة</span>
                        </a>
                        <a href="{{ route('export.pdf', $resume) }}"
                           class="flex items-center justify-center space-x-2 space-x-reverse px-4 py-3 bg-gradient-to-r from-green-600 to-green-700 text-white rounded-lg hover:from-green-700 hover:to-green-800 shadow-md transition-all">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                            </svg>
                            <span class="text-sm">تصدير</span>
                        </a>
                    </div>
                </div>

                <!-- Main Editor Area -->
                <div class="lg:col-span-2 space-y-6">
                    <div class="bg-white rounded-xl shadow-sm overflow-hidden fade-in" style="animation-delay: 0.2s;">
                        <!-- Tab Navigation -->
                        <div class="border-b border-gray-200" x-data="{ tab: 'edit' }">
                            <nav class="flex space-x-2 space-x-reverse px-4 md:px-6 overflow-x-auto" aria-label="Tabs">
                                <button @click="tab = 'edit'"
                                        :class="tab === 'edit' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'"
                                        class="py-4 px-4 border-b-2 font-medium text-sm transition-colors whitespace-nowrap flex items-center space-x-2 space-x-reverse">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                    </svg>
                                    <span>تحرير</span>
                                </button>
                                <button @click="tab = 'preview'"
                                        :class="tab === 'preview' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'"
                                        class="py-4 px-4 border-b-2 font-medium text-sm transition-colors whitespace-nowrap flex items-center space-x-2 space-x-reverse">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                    </svg>
                                    <span>معاينة مباشرة</span>
                                </button>
                            </nav>

                            <!-- Edit Tab -->
                            <div x-show="tab === 'edit'" class="p-4 md:p-6">
                                @livewire('resume-editor', ['resume' => $resume])
                            </div>

                            <!-- Preview Tab -->
                            <div x-show="tab === 'preview'" x-cloak class="p-4 md:p-6 bg-gray-50">
                                <div class="bg-white rounded-lg shadow-lg overflow-hidden">
                                    @livewire('resume-live-preview', ['resume' => $resume])
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Tips Card -->
                    <div class="bg-gradient-to-br from-blue-50 to-indigo-50 border border-blue-200 rounded-xl p-4 md:p-6 fade-in" style="animation-delay: 0.3s;">
                        <div class="flex items-start space-x-3 space-x-reverse">
                            <div class="bg-blue-100 rounded-full p-2 flex-shrink-0">
                                <svg class="w-5 h-5 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                                </svg>
                            </div>
                            <div class="flex-1">
                                <h4 class="text-sm font-bold text-blue-900 mb-2">💡 نصائح لسيرة ذاتية احترافية</h4>
                                <ul class="text-xs text-blue-800 space-y-1.5">
                                    <li class="flex items-start">
                                        <span class="text-blue-500 ml-2">✓</span>
                                        <span>استخدم لغة واضحة ومباشرة وتجنب الجمل المعقدة</span>
                                    </li>
                                    <li class="flex items-start">
                                        <span class="text-blue-500 ml-2">✓</span>
                                        <span>ركز على الإنجازات القابلة للقياس بالأرقام والنتائج</span>
                                    </li>
                                    <li class="flex items-start">
                                        <span class="text-blue-500 ml-2">✓</span>
                                        <span>راجع الأخطاء الإملائية والنحوية بعناية</span>
                                    </li>
                                    <li class="flex items-start">
                                        <span class="text-blue-500 ml-2">✓</span>
                                        <span>اجعل سيرتك في صفحة أو صفحتين كحد أقصى</span>
                                    </li>
                                    <li class="flex items-start">
                                        <span class="text-blue-500 ml-2">✓</span>
                                        <span>خصص سيرتك لكل وظيفة تتقدم إليها</span>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Auto-save notification -->
    <div id="autoSaveNotification"
         class="hidden fixed bottom-6 left-6 bg-gradient-to-r from-green-500 to-green-600 text-white px-6 py-3 rounded-xl shadow-2xl text-sm z-50 flex items-center space-x-2 space-x-reverse toast">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
        </svg>
        <span class="font-medium">تم الحفظ تلقائياً</span>
    </div>

    @push('scripts')
        <script>
            // Auto-save function with debouncing
            let autoSaveTimeout;
            function autoSave(form) {
                clearTimeout(autoSaveTimeout);
                autoSaveTimeout = setTimeout(() => {
                    const formData = new FormData(form);

                    fetch(form.action, {
                        method: 'POST',
                        body: formData,
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        }
                    })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                showNotification();
                            }
                        })
                        .catch(error => {
                            console.error('Auto-save error:', error);
                        });
                }, 1500);
            }

            // Show notification with animation
            function showNotification() {
                const notification = document.getElementById('autoSaveNotification');
                notification.classList.remove('hidden');

                setTimeout(() => {
                    notification.classList.add('hidden');
                }, 2500);
            }

            // Livewire events
            document.addEventListener('livewire:init', () => {
                Livewire.on('sectionAdded', () => {
                    showNotification();
                    setTimeout(() => {
                        window.location.reload();
                    }, 1000);
                });

                Livewire.on('sectionUpdated', () => {
                    showNotification();
                });

                Livewire.on('sectionDeleted', () => {
                    showNotification();
                });

                Livewire.on('saved', () => {
                    showNotification();
                });
            });

            // Prevent accidental page leave
            let formChanged = false;
            document.querySelectorAll('input, textarea, select').forEach(element => {
                element.addEventListener('change', () => {
                    formChanged = true;
                });
            });

            window.addEventListener('beforeunload', (e) => {
                if (formChanged) {
                    e.preventDefault();
                    e.returnValue = '';
                }
            });

            // Mobile responsive menu
            const mobileMenuToggle = document.getElementById('mobile-menu-toggle');
            if (mobileMenuToggle) {
                mobileMenuToggle.addEventListener('click', () => {
                    document.getElementById('mobile-menu').classList.toggle('hidden');
                });
            }
        </script>
    @endpush
@endsection
