@extends('layouts.app')

@section('title', 'القوالب')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">قوالب السيرة الذاتية</h1>
            <p class="text-gray-600 mt-2">اختر القالب المناسب لسيرتك الذاتية</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
            <!-- Sidebar Filters -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-lg shadow-sm p-6 sticky top-4">
                    <!-- Search -->
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-2">بحث</label>
                        <form method="GET" action="{{ route('templates.index') }}" id="searchForm">
                            <div class="relative">
                                <input type="text"
                                       name="search"
                                       value="{{ request('search') }}"
                                       placeholder="ابحث عن قالب..."
                                       class="w-full px-4 py-2 pr-10 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all">
                                <button type="submit" class="absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-gray-600">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                    </svg>
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- Categories -->
                    <div class="mb-6">
                        <h3 class="text-sm font-medium text-gray-900 mb-3">التصنيف</h3>
                        <div class="space-y-2">
                            @foreach($categories as $key => $label)
                                <a href="{{ route('templates.index', array_merge(request()->except('page'), ['category' => $key])) }}"
                                   class="flex items-center justify-between px-3 py-2 rounded-lg transition-all {{ request('category', 'all') == $key ? 'bg-blue-50 text-blue-700 font-medium' : 'text-gray-700 hover:bg-gray-50' }}">
                                    <span>{{ $label }}</span>
                                    @if($key !== 'all')
                                        <span class="text-xs {{ request('category', 'all') == $key ? 'bg-blue-200 text-blue-800' : 'bg-gray-200 text-gray-600' }} px-2 py-1 rounded-full">
                                            {{ \App\Models\Template::active()->where('category', $key)->count() }}
                                        </span>
                                    @endif
                                </a>
                            @endforeach
                        </div>
                    </div>

                    <!-- Type Filter -->
                    <div class="mb-6">
                        <h3 class="text-sm font-medium text-gray-900 mb-3">النوع</h3>
                        <div class="space-y-2">
                            <a href="{{ route('templates.index', array_merge(request()->except(['type', 'page']))) }}"
                               class="flex items-center px-3 py-2 rounded-lg transition-all {{ !request('type') ? 'bg-blue-50 text-blue-700 font-medium' : 'text-gray-700 hover:bg-gray-50' }}">
                                <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                                </svg>
                                الكل
                            </a>
                            <a href="{{ route('templates.index', array_merge(request()->except('page'), ['type' => 'free'])) }}"
                               class="flex items-center px-3 py-2 rounded-lg transition-all {{ request('type') == 'free' ? 'bg-blue-50 text-blue-700 font-medium' : 'text-gray-700 hover:bg-gray-50' }}">
                                <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                مجاني
                            </a>
                            <a href="{{ route('templates.index', array_merge(request()->except('page'), ['type' => 'premium'])) }}"
                               class="flex items-center px-3 py-2 rounded-lg transition-all {{ request('type') == 'premium' ? 'bg-blue-50 text-blue-700 font-medium' : 'text-gray-700 hover:bg-gray-50' }}">
                                <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/>
                                </svg>
                                مميز
                            </a>
                        </div>
                    </div>

                    <!-- Popular Templates -->
                    @if(isset($popularTemplates) && $popularTemplates->isNotEmpty())
                        <div class="border-t pt-6">
                            <h3 class="text-sm font-medium text-gray-900 mb-3">الأكثر شعبية</h3>
                            <div class="space-y-3">
                                @foreach($popularTemplates as $template)
                                    <a href="{{ route('templates.show', $template) }}" class="block group">
                                        <div class="flex items-center gap-3">
                                            <img src="{{ $template->thumbnail_url }}"
                                                 alt="{{ $template->name }}"
                                                 class="w-12 h-16 object-cover rounded shadow-sm group-hover:shadow-md transition-shadow">
                                            <div class="flex-1 min-w-0">
                                                <p class="text-sm font-medium text-gray-900 group-hover:text-blue-600 truncate transition-colors">
                                                    {{ $template->name }}
                                                </p>
                                                <p class="text-xs text-gray-500 flex items-center mt-1">
                                                    <svg class="w-3 h-3 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                                                    </svg>
                                                    {{ number_format($template->downloads_count) }} تحميل
                                                </p>
                                            </div>
                                        </div>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Templates Grid -->
            <div class="lg:col-span-3">
                <!-- Active Filters -->
                @if(request()->hasAny(['category', 'type', 'search']))
                    <div class="mb-6 flex flex-wrap items-center gap-2 bg-gray-50 p-4 rounded-lg">
                        <span class="text-sm font-medium text-gray-700">الفلاتر النشطة:</span>

                        @if(request('category') && request('category') !== 'all')
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm bg-blue-100 text-blue-800">
                                {{ $categories[request('category')] ?? request('category') }}
                                <a href="{{ route('templates.index', array_merge(request()->except(['category', 'page']))) }}"
                                   class="mr-2 hover:text-blue-900 font-bold">×</a>
                            </span>
                        @endif

                        @if(request('type'))
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm bg-blue-100 text-blue-800">
                                {{ request('type') == 'free' ? 'مجاني' : 'مميز' }}
                                <a href="{{ route('templates.index', array_merge(request()->except(['type', 'page']))) }}"
                                   class="mr-2 hover:text-blue-900 font-bold">×</a>
                            </span>
                        @endif

                        @if(request('search'))
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm bg-blue-100 text-blue-800">
                                "{{ request('search') }}"
                                <a href="{{ route('templates.index', array_merge(request()->except(['search', 'page']))) }}"
                                   class="mr-2 hover:text-blue-900 font-bold">×</a>
                            </span>
                        @endif

                        <a href="{{ route('templates.index') }}" class="text-sm text-blue-600 hover:text-blue-700 font-medium mr-2">
                            إزالة الكل
                        </a>
                    </div>
                @endif

                <!-- Results Count & Sort -->
                <div class="mb-6 flex items-center justify-between">
                    <p class="text-sm text-gray-600">
                        عرض <span class="font-semibold">{{ $templates->count() }}</span> من أصل <span class="font-semibold">{{ $templates->total() }}</span> قالب
                    </p>

                    <!-- Optional: Add Sort Dropdown -->
                    <div class="relative">
                        <select class="px-4 py-2 pr-10 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent" onchange="window.location.href = this.value">
                            <option value="{{ route('templates.index', array_merge(request()->except(['sort', 'page']))) }}" {{ !request('sort') ? 'selected' : '' }}>الترتيب الافتراضي</option>
                            <option value="{{ route('templates.index', array_merge(request()->except('page'), ['sort' => 'popular'])) }}" {{ request('sort') == 'popular' ? 'selected' : '' }}>الأكثر شعبية</option>
                            <option value="{{ route('templates.index', array_merge(request()->except('page'), ['sort' => 'newest'])) }}" {{ request('sort') == 'newest' ? 'selected' : '' }}>الأحدث</option>
                        </select>
                    </div>
                </div>

                <!-- Templates Grid -->
                @if($templates->isNotEmpty())
                    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6 mb-8">
                        @foreach($templates as $template)
                            <div class="bg-white rounded-lg shadow-sm hover:shadow-xl transition-all duration-300 overflow-hidden group">
                                <!-- Template Thumbnail -->
                                <a href="{{ route('templates.show', $template) }}" class="block relative aspect-[3/4] overflow-hidden bg-gray-100">
                                    <img src="{{ $template->thumbnail_url }}"
                                         alt="{{ $template->name }}"
                                         loading="lazy"
                                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">

                                    <!-- Overlay on hover -->
                                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-black/0 to-black/0 opacity-0 group-hover:opacity-100 transition-all duration-300 flex items-center justify-center">
                                        <div class="transform translate-y-4 group-hover:translate-y-0 transition-transform duration-300">
                                            <span class="inline-flex items-center px-6 py-3 bg-white text-gray-900 rounded-lg hover:bg-gray-100 font-medium shadow-lg">
                                                <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                                </svg>
                                                معاينة
                                            </span>
                                        </div>
                                    </div>

                                    <!-- Premium Badge -->
                                    @if($template->is_premium)
                                        <span class="absolute top-3 left-3 px-3 py-1 bg-gradient-to-r from-yellow-400 to-yellow-500 text-yellow-900 text-xs font-bold rounded-full shadow-md flex items-center">
                                            <svg class="w-3 h-3 ml-1" fill="currentColor" viewBox="0 0 20 20">
                                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                            </svg>
                                            مميز
                                        </span>
                                    @else
                                        <span class="absolute top-3 left-3 px-3 py-1 bg-gradient-to-r from-green-400 to-green-500 text-green-900 text-xs font-bold rounded-full shadow-md">
                                            مجاني
                                        </span>
                                    @endif
                                </a>

                                <!-- Template Info -->
                                <div class="p-5">
                                    <div class="mb-3">
                                        <h3 class="font-bold text-lg text-gray-900 group-hover:text-blue-600 transition-colors mb-2">
                                            <a href="{{ route('templates.show', $template) }}">{{ $template->name }}</a>
                                        </h3>
                                        @if($template->description)
                                            <p class="text-sm text-gray-600 line-clamp-2 leading-relaxed">{{ $template->description }}</p>
                                        @endif
                                    </div>

                                    <div class="flex items-center justify-between mb-4">
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold {{ isset($template->category_color) ? 'bg-'.$template->category_color.'-100 text-'.$template->category_color.'-800' : 'bg-gray-100 text-gray-800' }}">
                                            {{ $template->category_label ?? 'عام' }}
                                        </span>

                                        <span class="text-xs text-gray-500 flex items-center">
                                            <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                                            </svg>
                                            {{ number_format($template->downloads_count) }}
                                        </span>
                                    </div>

                                    <a href="{{ route('templates.show', $template) }}"
                                       class="block w-full text-center px-4 py-3 bg-gradient-to-r from-blue-600 to-blue-700 text-white rounded-lg hover:from-blue-700 hover:to-blue-800 transition-all font-medium shadow-sm hover:shadow-md">
                                        استخدم القالب
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Pagination -->
                    <div class="mt-8">
                        {{ $templates->links() }}
                    </div>
                @else
                    <!-- Empty State -->
                    <div class="text-center py-16 bg-white rounded-lg shadow-sm">
                        <div class="inline-flex items-center justify-center w-16 h-16 bg-gray-100 rounded-full mb-4">
                            <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                        </div>
                        <h3 class="text-xl font-semibold text-gray-900 mb-2">لا توجد قوالب</h3>
                        <p class="text-gray-600 mb-6 max-w-md mx-auto">لم يتم العثور على قوالب تطابق معايير البحث الخاصة بك. جرب تعديل الفلاتر أو البحث عن شيء آخر.</p>
                        <div class="flex items-center justify-center gap-4">
                            @if(request()->hasAny(['category', 'type', 'search']))
                                <a href="{{ route('templates.index') }}" class="inline-flex items-center px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors font-medium">
                                    <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                                    </svg>
                                    إعادة تعيين الفلاتر
                                </a>
                            @endif
                            <a href="{{ route('templates.index') }}" class="inline-flex items-center px-6 py-3 border-2 border-gray-300 text-gray-700 rounded-lg hover:border-gray-400 hover:bg-gray-50 transition-colors font-medium">
                                عرض جميع القوالب
                            </a>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
