<!-- Skill Form -->
<div class="space-y-5">
    <!-- Skill Name -->
    <div>
        <label class="block text-sm font-semibold text-gray-700 mb-2">
            اسم المهارة <span class="text-red-500">*</span>
        </label>
        <input type="text" wire:model="sectionData.name"
               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all"
               placeholder="مثال: Laravel، التواصل الفعال، إدارة المشاريع">
        @error('sectionData.name')
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <!-- Category -->
    <div>
        <label class="block text-sm font-semibold text-gray-700 mb-2">
            فئة المهارة <span class="text-red-500">*</span>
        </label>
        <select wire:model="sectionData.category"
                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all">
            <option value="technical">تقنية (Technical)</option>
            <option value="soft">شخصية (Soft Skills)</option>
            <option value="language">لغوية</option>
            <option value="other">أخرى</option>
        </select>
        @error('sectionData.category')
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <!-- Level -->
    <div>
        <label class="block text-sm font-semibold text-gray-700 mb-2">
            مستوى الإتقان <span class="text-red-500">*</span>
        </label>
        <select wire:model="sectionData.level"
                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all">
            <option value="beginner">مبتدئ (Beginner)</option>
            <option value="intermediate">متوسط (Intermediate)</option>
            <option value="advanced">متقدم (Advanced)</option>
            <option value="expert">خبير (Expert)</option>
        </select>
        @error('sectionData.level')
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <!-- Percentage Slider -->
    <div>
        <div class="flex items-center justify-between mb-2">
            <label class="block text-sm font-semibold text-gray-700">
                مستوى الإتقان بالنسبة المئوية
            </label>
            <span class="text-lg font-bold text-blue-600">{{ $sectionData['percentage'] ?? 50 }}%</span>
        </div>
        <input type="range" wire:model="sectionData.percentage" min="0" max="100" step="5"
               class="w-full h-2 bg-gray-200 rounded-lg appearance-none cursor-pointer accent-blue-600">
        <div class="flex justify-between text-xs text-gray-500 mt-1">
            <span>0%</span>
            <span>25%</span>
            <span>50%</span>
            <span>75%</span>
            <span>100%</span>
        </div>
        @error('sectionData.percentage')
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <!-- Visual Representation -->
    <div class="pt-4 border-t border-gray-200">
        <p class="text-sm font-medium text-gray-700 mb-3">معاينة مستوى المهارة:</p>
        <div class="flex items-center space-x-2 space-x-reverse">
            <div class="flex-1 bg-gray-200 rounded-full h-3 overflow-hidden">
                <div class="bg-gradient-to-r from-blue-500 to-blue-600 h-3 rounded-full transition-all duration-300"
                     style="width: {{ $sectionData['percentage'] ?? 50 }}%"></div>
            </div>
            <span class="text-sm font-semibold text-gray-700 min-w-[80px]">
                @if(($sectionData['percentage'] ?? 50) < 25)
                    مبتدئ
                @elseif(($sectionData['percentage'] ?? 50) < 50)
                    أقل من متوسط
                @elseif(($sectionData['percentage'] ?? 50) < 75)
                    متوسط
                @elseif(($sectionData['percentage'] ?? 50) < 90)
                    متقدم
                @else
                    خبير
                @endif
            </span>
        </div>
    </div>

    <!-- Tips -->
    <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
        <div class="flex items-start space-x-2 space-x-reverse">
            <svg class="w-5 h-5 text-yellow-600 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
            </svg>
            <div>
                <p class="text-sm font-medium text-yellow-900">نصائح لإضافة المهارات:</p>
                <ul class="mt-2 text-xs text-yellow-800 space-y-1 list-disc list-inside">
                    <li>ركز على المهارات ذات الصلة بالوظيفة المستهدفة</li>
                    <li>كن صادقاً في تقييم مستوى إتقانك</li>
                    <li>أضف المهارات التقنية أولاً، ثم المهارات الشخصية</li>
                </ul>
            </div>
        </div>
    </div>
</div>
