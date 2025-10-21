@extends('layouts.guest')

@section('title', 'الأسعار والخطط')

@section('content')
    <!-- Hero Section -->
    <div class="bg-gradient-to-r from-blue-600 to-purple-600 text-white py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-4xl md:text-5xl font-bold mb-4">اختر الخطة المناسبة لك</h1>
            <p class="text-xl text-blue-100 max-w-2xl mx-auto">ابدأ مجاناً أو احصل على مزايا إضافية مع الخطط المدفوعة</p>
        </div>
    </div>

    <!-- Pricing Cards -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-12 pb-16">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @foreach($plans as $plan)
                <div class="bg-white rounded-2xl shadow-xl overflow-hidden {{ $plan->slug === 'pro' ? 'ring-4 ring-blue-500 transform scale-105' : '' }} hover:shadow-2xl transition-all">
                    <!-- Popular Badge -->
                    @if($plan->slug === 'pro')
                        <div class="bg-blue-600 text-white text-center py-2 text-sm font-semibold">
                            الأكثر شعبية ⭐
                        </div>
                    @endif

                    <div class="p-8">
                        <!-- Plan Header -->
                        <div class="text-center mb-6">
                            <h3 class="text-2xl font-bold text-gray-900 mb-2">{{ $plan->name }}</h3>
                            <div class="flex items-baseline justify-center">
                            <span class="text-5xl font-extrabold text-gray-900">
                                @if($plan->price > 0)
                                    ${{ $plan->price }}
                                @else
                                    مجاني
                                @endif
                            </span>
                                @if($plan->price > 0)
                                    <span class="text-gray-500 mr-2">/{{ $plan->billing_period === 'monthly' ? 'شهرياً' : 'سنوياً' }}</span>
                                @endif
                            </div>
                        </div>

                        <!-- Features List -->
                        <ul class="space-y-4 mb-8">
                            @php
                                $features = $plan->features;
                                $limits = $plan->limits;
                            @endphp

                                <!-- Resumes -->
                            <li class="flex items-start">
                                <svg class="w-5 h-5 text-green-500 ml-2 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"/>
                                </svg>
                                <span class="text-gray-700">
                                @if($limits['max_resumes'] >= 999999)
                                        سير ذاتية <strong>غير محدودة</strong>
                                    @else
                                        <strong>{{ $limits['max_resumes'] }}</strong> {{ $limits['max_resumes'] == 1 ? 'سيرة ذاتية' : 'سير ذاتية' }}
                                    @endif
                            </span>
                            </li>

                            <!-- Templates -->
                            <li class="flex items-start">
                                <svg class="w-5 h-5 text-green-500 ml-2 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"/>
                                </svg>
                                <span class="text-gray-700">
                                @if($limits['premium_templates'] ?? false)
                                        الوصول لجميع القوالب <strong>المميزة</strong>
                                    @else
                                        قوالب <strong>أساسية</strong> فقط
                                    @endif
                            </span>
                            </li>

                            <!-- Export Formats -->
                            <li class="flex items-start">
                                <svg class="w-5 h-5 text-green-500 ml-2 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"/>
                                </svg>
                                <span class="text-gray-700">
                                تصدير:
                                <strong>
                                    @php
                                        $formats = $limits['export_formats'] ?? ['pdf'];
                                        echo implode(', ', array_map('strtoupper', $formats));
                                    @endphp
                                </strong>
                            </span>
                            </li>

                            <!-- Watermark -->
                            <li class="flex items-start">
                                @if($limits['remove_watermark'] ?? false)
                                    <svg class="w-5 h-5 text-green-500 ml-2 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"/>
                                    </svg>
                                    <span class="text-gray-700">بدون علامة مائية</span>
                                @else
                                    <svg class="w-5 h-5 text-gray-400 ml-2 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"/>
                                    </svg>
                                    <span class="text-gray-400">مع علامة مائية</span>
                                @endif
                            </li>

                            <!-- AI Features -->
                            @if(($limits['ai_words_limit'] ?? 0) > 0)
                                <li class="flex items-start">
                                    <svg class="w-5 h-5 text-green-500 ml-2 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"/>
                                    </svg>
                                    <span class="text-gray-700">
                                    @if($limits['ai_words_limit'] >= 999999)
                                            كتابة بالذكاء الاصطناعي <strong>غير محدودة</strong>
                                        @else
                                            <strong>{{ number_format($limits['ai_words_limit']) }}</strong> كلمة بالذكاء الاصطناعي
                                        @endif
                                </span>
                                </li>
                            @endif

                            <!-- Additional Features -->
                            @foreach($features as $feature)
                                <li class="flex items-start">
                                    <svg class="w-5 h-5 text-green-500 ml-2 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"/>
                                    </svg>
                                    <span class="text-gray-700">{{ $feature }}</span>
                                </li>
                            @endforeach
                        </ul>

                        <!-- CTA Button -->
                        @auth
                            @if($currentSubscription && $currentSubscription->plan_id === $plan->id)
                                <button disabled class="w-full px-6 py-3 bg-gray-300 text-gray-600 rounded-lg font-semibold cursor-not-allowed">
                                    الخطة الحالية ✓
                                </button>
                            @else
                                <a href="{{ route('subscription.checkout', $plan) }}" class="block w-full px-6 py-3 {{ $plan->slug === 'pro' ? 'bg-blue-600 hover:bg-blue-700' : 'bg-gray-800 hover:bg-gray-900' }} text-white text-center rounded-lg font-semibold transition-colors">
                                    @if($plan->price > 0)
                                        اشترك الآن
                                    @else
                                        ابدأ مجاناً
                                    @endif
                                </a>
                            @endif
                        @else
                            <a href="{{ route('register') }}" class="block w-full px-6 py-3 {{ $plan->slug === 'pro' ? 'bg-blue-600 hover:bg-blue-700' : 'bg-gray-800 hover:bg-gray-900' }} text-white text-center rounded-lg font-semibold transition-colors">
                                @if($plan->price > 0)
                                    ابدأ التجربة المجانية
                                @else
                                    ابدأ مجاناً
                                @endif
                            </a>
                        @endauth

                        @if($plan->trial_days > 0 && $plan->price > 0)
                            <p class="text-center text-xs text-gray-500 mt-3">
                                تجربة مجانية لمدة {{ $plan->trial_days }} يوم
                            </p>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>

        <!-- FAQ Section -->
        <div class="mt-20 max-w-3xl mx-auto">
            <h2 class="text-3xl font-bold text-center text-gray-900 mb-10">الأسئلة الشائعة</h2>

            <div class="space-y-4" x-data="{ open: null }">
                <div class="bg-white rounded-lg shadow">
                    <button @click="open = open === 1 ? null : 1" class="w-full px-6 py-4 text-right flex items-center justify-between">
                        <span class="font-semibold text-gray-900">هل يمكنني الترقية أو التخفيض في أي وقت؟</span>
                        <svg class="w-5 h-5 text-gray-500" :class="{ 'rotate-180': open === 1 }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div x-show="open === 1" x-cloak class="px-6 pb-4">
                        <p class="text-gray-600">نعم، يمكنك تغيير خطتك في أي وقت. سيتم احتساب الفرق بشكل تناسبي.</p>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow">
                    <button @click="open = open === 2 ? null : 2" class="w-full px-6 py-4 text-right flex items-center justify-between">
                        <span class="font-semibold text-gray-900">هل تتوفر ضمانة استرداد الأموال؟</span>
                        <svg class="w-5 h-5 text-gray-500" :class="{ 'rotate-180': open === 2 }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div x-show="open === 2" x-cloak class="px-6 pb-4">
                        <p class="text-gray-600">نعم، نوفر ضمان استرداد الأموال لمدة 30 يوماً إذا لم تكن راضياً عن الخدمة.</p>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow">
                    <button @click="open = open === 3 ? null : 3" class="w-full px-6 py-4 text-right flex items-center justify-between">
                        <span class="font-semibold text-gray-900">ماذا يحدث عند انتهاء الاشتراك؟</span>
                        <svg class="w-5 h-5 text-gray-500" :class="{ 'rotate-180': open === 3 }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div x-show="open === 3" x-cloak class="px-6 pb-4">
                        <p class="text-gray-600">ستنتقل تلقائياً للخطة المجانية ولن تفقد سيرك الذاتية، لكن ستكون محدوداً بمميزات الخطة المجانية.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    @endpush
@endsection
