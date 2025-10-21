<!-- Certificate Form -->
<div class="space-y-5">
    <!-- Certificate Name -->
    <div>
        <label class="block text-sm font-semibold text-gray-700 mb-2">
            اسم الشهادة أو الدورة <span class="text-red-500">*</span>
        </label>
        <input type="text" wire:model="sectionData.name"
               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all"
               placeholder="مثال: شهادة AWS Certified Solutions Architect">
        @error('sectionData.name')
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <!-- Issuing Organization -->
    <div>
        <label class="block text-sm font-semibold text-gray-700 mb-2">
            الجهة المانحة <span class="text-red-500">*</span>
        </label>
        <input type="text" wire:model="sectionData.issuing_organization"
               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all"
               placeholder="مثال: Amazon Web Services، Coursera، Udacity">
        @error('sectionData.issuing_organization')
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <!-- Issue Date & Expiration Date -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">
                تاريخ الحصول على الشهادة <span class="text-red-500">*</span>
            </label>
            <input type="date" wire:model="sectionData.issue_date"
                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all">
            @error('sectionData.issue_date')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">تاريخ انتهاء الصلاحية</label>
            <input type="date" wire:model="sectionData.expiration_date"
                   :disabled="sectionData.does_not_expire"
                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all disabled:bg-gray-100 disabled:cursor-not-allowed">
            @error('sectionData.expiration_date')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <!-- Does Not Expire -->
    <div class="flex items-center">
        <input type="checkbox" wire:model="sectionData.does_not_expire" id="does_not_expire"
               class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
        <label for="does_not_expire" class="mr-2 text-sm font-medium text-gray-700">
            هذه الشهادة لا تنتهي صلاحيتها
        </label>
    </div>

    <!-- Credential ID & URL -->
    <div class="pt-4 border-t border-gray-200">
        <h4 class="text-sm font-semibold text-gray-700 mb-4 flex items-center">
            <svg class="w-5 h-5 ml-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
            </svg>
            معلومات التحقق (اختياري)
        </h4>

        <div class="space-y-4">
            <!-- Credential ID -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">رقم الشهادة / Credential ID</label>
                <input type="text" wire:model="sectionData.credential_id"
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all"
                       placeholder="مثال: ABC123XYZ456" dir="ltr">
                @error('sectionData.credential_id')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Credential URL -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2 flex items-center">
                    <svg class="w-4 h-4 ml-1 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/>
                    </svg>
                    رابط الشهادة
                </label>
                <input type="url" wire:model="sectionData.credential_url"
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all"
                       placeholder="https://www.credential-site.com/verify/your-certificate" dir="ltr">
                @error('sectionData.credential_url')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
                <p class="mt-1 text-xs text-gray-500">
                    <svg class="w-3 h-3 inline ml-1" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                    </svg>
                    أضف رابط التحقق من الشهادة إن وجد لزيادة المصداقية
                </p>
            </div>
        </div>
    </div>

    <!-- Description -->
    <div>
        <label class="block text-sm font-semibold text-gray-700 mb-2">
            وصف الشهادة أو ما تعلمته (اختياري)
        </label>
        <textarea wire:model="sectionData.description" rows="3"
                  class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all resize-none"
                  placeholder="وصف مختصر عن محتوى الدورة أو المهارات التي اكتسبتها..."></textarea>
        @error('sectionData.description')
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <!-- Preview Card -->
    @if($sectionData['name'] && $sectionData['issuing_organization'])
        <div class="pt-4 border-t border-gray-200">
            <p class="text-sm font-medium text-gray-700 mb-3">معاينة الشهادة:</p>
            <div class="bg-gradient-to-br from-red-50 to-orange-50 border-2 border-red-200 rounded-xl p-6 shadow-sm">
                <div class="flex items-start space-x-3 space-x-reverse">
                    <div class="bg-red-100 rounded-full p-3 flex-shrink-0">
                        <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                        </svg>
                    </div>
                    <div class="flex-1">
                        <h4 class="font-bold text-gray-900 text-lg">{{ $sectionData['name'] }}</h4>
                        <p class="text-gray-700 font-medium mt-1">{{ $sectionData['issuing_organization'] }}</p>
                        @if($sectionData['issue_date'])
                            <p class="text-sm text-gray-600 mt-2">
                                صدرت في: {{ \Carbon\Carbon::parse($sectionData['issue_date'])->format('Y') }}
                                @if($sectionData['does_not_expire'])
                                    • لا تنتهي صلاحيتها
                                @elseif($sectionData['expiration_date'])
                                    • تنتهي في: {{ \Carbon\Carbon::parse($sectionData['expiration_date'])->format('Y') }}
                                @endif
                            </p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Tips -->
    <div class="bg-red-50 border border-red-200 rounded-lg p-4">
        <div class="flex items-start space-x-2 space-x-reverse">
            <svg class="w-5 h-5 text-red-600 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
            </svg>
            <div>
                <p class="text-sm font-medium text-red-900">نصائح لإضافة الشهادات:</p>
                <ul class="mt-2 text-xs text-red-800 space-y-1 list-disc list-inside">
                    <li>أضف الشهادات ذات الصلة بالمجال الذي تتقدم إليه</li>
                    <li>رتب الشهادات من الأحدث إلى الأقدم</li>
                    <li>أضف رابط التحقق إذا كانت الشهادة متاحة على الإنترنت</li>
                    <li>الشهادات المعتمدة دولياً تضيف قيمة كبيرة لسيرتك الذاتية</li>
                </ul>
            </div>
        </div>
    </div>
</div>
