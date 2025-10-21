@extends('layouts.app')

@section('title', 'إتمام الاشتراك')

@section('content')
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">إتمام الاشتراك</h1>
            <p class="text-gray-600 mt-2">اشترك في خطة {{ $plan->name }} وابدأ رحلتك المهنية</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Payment Form -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-lg shadow-lg p-6">
                    <h2 class="text-xl font-semibold mb-6">معلومات الدفع</h2>

                    <form action="{{ route('subscription.subscribe', $plan) }}" method="POST">
                        @csrf

                        <!-- Payment Method -->
                        <div class="mb-6">
                            <label class="block text-sm font-medium text-gray-700 mb-3">طريقة الدفع</label>
                            <div class="space-y-3">
                                <label class="flex items-center p-4 border-2 border-gray-200 rounded-lg cursor-pointer hover:border-blue-500 transition-colors">
                                    <input type="radio" name="payment_method" value="card" checked class="ml-3">
                                    <div class="flex items-center">
                                        <svg class="w-8 h-8 text-blue-600 ml-3" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M4 4a2 2 0 00-2 2v1h16V6a2 2 0 00-2-2H4z"/>
                                            <path fill-rule="evenodd" d="M18 9H2v5a2 2 0 002 2h12a2 2 0 002-2V9zM4 13a1 1 0 011-1h1a1 1 0 110 2H5a1 1 0 01-1-1zm5-1a1 1 0 100 2h1a1 1 0 100-2H9z"/>
                                        </svg>
                                        <div>
                                            <p class="font-semibold">بطاقة ائتمان</p>
                                            <p class="text-xs text-gray-500">Visa, Mastercard, American Express</p>
                                        </div>
                                    </div>
                                </label>

                                <label class="flex items-center p-4 border-2 border-gray-200 rounded-lg cursor-pointer hover:border-blue-500 transition-colors">
                                    <input type="radio" name="payment_method" value="paypal" class="ml-3">
                                    <div class="flex items-center">
                                        <svg class="w-8 h-8 text-blue-600 ml-3" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M4 4a2 2 0 00-2 2v4a2 2 0 002 2V6h10a2 2 0 00-2-2H4zm2 6a2 2 0 012-2h8a2 2 0 012 2v4a2 2 0 01-2 2H8a2 2 0 01-2-2v-4zm6 4a2 2 0 100-4 2 2 0 000 4z"/>
                                        </svg>
                                        <div>
                                            <p class="font-semibold">PayPal</p>
                                            <p class="text-xs text-gray-500">ادفع بحساب PayPal الخاص بك</p>
                                        </div>
                                    </div>
                                </label>
                            </div>
                        </div>

                        <!-- Coupon Code -->
                        <div class="mb-6">
                            <label class="block text-sm font-medium text-gray-700 mb-2">كود الخصم (اختياري)</label>
                            <div class="flex space-x-2 space-x-reverse">
                                <input type="text" name="coupon_code" placeholder="أدخل كود الخصم" class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                                <button type="button" onclick="applyCoupon()" class="px-6 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 font-medium">
                                    تطبيق
                                </button>
                            </div>
                            <div id="coupon-message" class="mt-2 text-sm"></div>
                        </div>

                        <!-- Terms -->
                        <div class="mb-6">
                            <label class="flex items-start">
                                <input type="checkbox" required class="mt-1 ml-2 rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                                <span class="text-sm text-gray-600">
                                أوافق على <a href="#" class="text-blue-600 hover:text-blue-700">الشروط والأحكام</a> و <a href="#" class="text-blue-600 hover:text-blue-700">سياسة الخصوصية</a>
                            </span>
                            </label>
                        </div>

                        <!-- Submit Button -->
                        <button type="submit" class="w-full px-6 py-4 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-semibold text-lg transition-colors">
                            اشترك الآن - ${{ $pricing['final_price'] }}
                        </button>

                        @if($plan->trial_days > 0)
                            <p class="text-center text-sm text-gray-500 mt-3">
                                سيتم خصم المبلغ بعد {{ $plan->trial_days }} يوم من التجربة المجانية
                            </p>
                        @endif
                    </form>
                </div>

                <!-- Security Badge -->
                <div class="mt-6 flex items-center justify-center space-x-4 space-x-reverse text-sm text-gray-500">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 text-green-500 ml-1" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M2.166 4.999A11.954 11.954 0 0010 1.944 11.954 11.954 0 0017.834 5c.11.65.166 1.32.166 2.001 0 5.225-3.34 9.67-8 11.317C5.34 16.67 2 12.225 2 7c0-.682.057-1.35.166-2.001zm11.541 3.708a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"/>
                        </svg>
                        <span>دفع آمن ومشفر</span>
                    </div>
                    <div class="flex items-center">
                        <svg class="w-5 h-5 text-green-500 ml-1" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"/>
                        </svg>
                        <span>ضمان استرداد 30 يوم</span>
                    </div>
                </div>
            </div>

            <!-- Order Summary -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-lg shadow-lg p-6 sticky top-4">
                    <h2 class="text-xl font-semibold mb-6">ملخص الطلب</h2>

                    <div class="space-y-4 mb-6">
                        <div class="flex justify-between">
                            <span class="text-gray-600">الخطة</span>
                            <span class="font-semibold">{{ $plan->name }}</span>
                        </div>

                        <div class="flex justify-between">
                            <span class="text-gray-600">فترة الفوترة</span>
                            <span class="font-semibold">{{ $plan->billing_period === 'monthly' ? 'شهرياً' : 'سنوياً' }}</span>
                        </div>

                        <div class="border-t border-gray-200 pt-4">
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-600">السعر الأساسي</span>
                                <span>${{ $pricing['base_price'] }}</span>
                            </div>

                            @if($pricing['discount'] > 0)
                                <div class="flex justify-between text-sm text-green-600 mt-2">
                                    <span>الخصم</span>
                                    <span>-${{ $pricing['discount'] }}</span>
                                </div>
                            @endif
                        </div>

                        <div class="border-t border-gray-200 pt-4">
                            <div class="flex justify-between text-lg font-bold">
                                <span>الإجمالي</span>
                                <span class="text-blue-600">${{ $pricing['final_price'] }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Features Summary -->
                    <div class="border-t border-gray-200 pt-6">
                        <h3 class="font-semibold mb-3 text-sm text-gray-700">ما ستحصل عليه:</h3>
                        <ul class="space-y-2 text-sm text-gray-600">
                            @php $limits = $plan->limits; @endphp

                            <li class="flex items-center">
                                <svg class="w-4 h-4 text-green-500 ml-2" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"/>
                                </svg>
                                @if($limits['max_resumes'] >= 999999)
                                    سير ذاتية غير محدودة
                                @else
                                    {{ $limits['max_resumes'] }} سير ذاتية
                                @endif
                            </li>

                            @if($limits['premium_templates'] ?? false)
                                <li class="flex items-center">
                                    <svg class="w-4 h-4 text-green-500 ml-2" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"/>
                                    </svg>
                                    جميع القوالب المميزة
                                </li>
                            @endif

                            @if($limits['remove_watermark'] ?? false)
                                <li class="flex items-center">
                                    <svg class="w-4 h-4 text-green-500 ml-2" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"/>
                                    </svg>
                                    بدون علامة مائية
                                </li>
                            @endif

                            @foreach($plan->features as $feature)
                                <li class="flex items-center">
                                    <svg class="w-4 h-4 text-green-500 ml-2" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"/>
                                    </svg>
                                    {{ $feature }}
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            function applyCoupon() {
                const code = document.querySelector('input[name="coupon_code"]').value;
                const messageEl = document.getElementById('coupon-message');

                if (!code) {
                    messageEl.innerHTML = '<span class="text-red-600">الرجاء إدخال كود الخصم</span>';
                    return;
                }

                fetch('{{ route("subscription.apply-coupon") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        code: code,
                        plan_id: {{ $plan->id }}
                    })
                })
                    .then(res => res.json())
                    .then(data => {
                        if (data.success) {
                            messageEl.innerHTML = `<span class="text-green-600">✓ ${data.message}</span>`;
                        } else {
                            messageEl.innerHTML = `<span class="text-red-600">✗ ${data.message}</span>`;
                        }
                    })
                    .catch(err => {
                        messageEl.innerHTML = '<span class="text-red-600">حدث خطأ، حاول مرة أخرى</span>';
                    });
            }
        </script>
    @endpush
@endsection
