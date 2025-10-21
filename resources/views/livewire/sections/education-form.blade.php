<!-- Education Form -->
<div class="space-y-5">
    <!-- Degree -->
    <div>
        <label class="block text-sm font-semibold text-gray-700 mb-2">
            الدرجة العلمية <span class="text-red-500">*</span>
        </label>
        <input type="text" wire:model="sectionData.degree"
               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all"
               placeholder="مثال: بكالوريوس">
        @error('sectionData.degree')
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <!-- Field of Study -->
    <div>
        <label class="block text-sm font-semibold text-gray-700 mb-2">
            التخصص <span class="text-red-500">*</span>
        </label>
        <input type="text" wire:model="sectionData.field_of_study"
               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all"
               placeholder="مثال: علوم الحاسب">
        @error('sectionData.field_of_study')
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <!-- Institution & Location -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">
                اسم المؤسسة التعليمية <span class="text-red-500">*</span>
            </label>
            <input type="text" wire:model="sectionData.institution"
                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all"
                   placeholder="مثال: جامعة القاهرة">
            @error('sectionData.institution')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">الموقع</label>
            <input type="text" wire:model="sectionData.location"
                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all"
                   placeholder="مثال: القاهرة، مصر">
            @error('sectionData.location')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <!-- Date Range -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">
                تاريخ البداية <span class="text-red-500">*</span>
            </label>
            <input type="date" wire:model="sectionData.start_date"
                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all">
            @error('sectionData.start_date')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">تاريخ التخرج</label>
            <input type="date" wire:model="sectionData.end_date"
                   :disabled="sectionData.is_current"
                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all disabled:bg-gray-100 disabled:cursor-not-allowed">
            @error('sectionData.end_date')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <!-- Currently Studying -->
    <div class="flex items-center">
        <input type="checkbox" wire:model="sectionData.is_current" id="is_current_education"
               class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
        <label for="is_current_education" class="mr-2 text-sm font-medium text-gray-700">
            ما زلت أدرس حالياً
        </label>
    </div>

    <!-- Grade -->
    <div>
        <label class="block text-sm font-semibold text-gray-700 mb-2">التقدير أو المعدل</label>
        <input type="text" wire:model="sectionData.grade"
               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all"
               placeholder="مثال: 3.8/4.0 أو امتياز">
        @error('sectionData.grade')
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <!-- Description -->
    <div>
        <label class="block text-sm font-semibold text-gray-700 mb-2">
            وصف إضافي (اختياري)
        </label>
        <textarea wire:model="sectionData.description" rows="3"
                  class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all resize-none"
                  placeholder="معلومات إضافية عن دراستك، مثل رسالة التخرج أو مواد التخصص..."></textarea>
        @error('sectionData.description')
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <!-- Activities -->
    <div class="pt-4 border-t border-gray-200">
        <div class="flex items-center justify-between mb-3">
            <label class="block text-sm font-semibold text-gray-700 flex items-center">
                <svg class="w-5 h-5 ml-2 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                </svg>
                الأنشطة والمشاركات (اختياري)
            </label>
            <button type="button" wire:click="addActivity"
                    class="px-3 py-1 text-sm bg-purple-50 text-purple-600 rounded-lg hover:bg-purple-100 transition-colors flex items-center">
                <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                </svg>
                إضافة نشاط
            </button>
        </div>

        @if(isset($sectionData['activities']) && count($sectionData['activities']) > 0)
            <div class="space-y-3">
                @foreach($sectionData['activities'] as $index => $activity)
                    <div class="flex items-start space-x-2 space-x-reverse">
                        <div class="flex-1">
                            <input type="text" wire:model="sectionData.activities.{{ $index }}"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all"
                                   placeholder="مثال: عضو نادي البرمجة الجامعي">
                            @error('sectionData.activities.' . $index)
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        <button type="button" wire:click="removeActivity({{ $index }})"
                                class="mt-2 p-2 text-red-500 hover:text-red-700 hover:bg-red-50 rounded-lg transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                            </svg>
                        </button>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-6 bg-gray-50 rounded-lg border-2 border-dashed border-gray-300">
                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                </svg>
                <p class="mt-2 text-sm text-gray-500">أضف الأنشطة والمشاركات الطلابية إن وجدت</p>
            </div>
        @endif
    </div>
</div>
