<!-- Experience Form -->
<div class="space-y-5">
    <!-- Job Title -->
    <div>
        <label class="block text-sm font-semibold text-gray-700 mb-2">
            المسمى الوظيفي <span class="text-red-500">*</span>
        </label>
        <input type="text" wire:model="sectionData.job_title"
               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all"
               placeholder="مثال: مطور Full Stack">
        @error('sectionData.job_title')
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <!-- Company & Location -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">
                اسم الشركة <span class="text-red-500">*</span>
            </label>
            <input type="text" wire:model="sectionData.company"
                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all"
                   placeholder="مثال: شركة التقنية المتقدمة">
            @error('sectionData.company')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">موقع العمل</label>
            <input type="text" wire:model="sectionData.location"
                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all"
                   placeholder="مثال: القاهرة، مصر">
            @error('sectionData.location')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <!-- Employment Type -->
    <div>
        <label class="block text-sm font-semibold text-gray-700 mb-2">
            نوع التوظيف <span class="text-red-500">*</span>
        </label>
        <select wire:model="sectionData.employment_type"
                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all">
            <option value="full_time">دوام كامل</option>
            <option value="part_time">دوام جزئي</option>
            <option value="contract">عقد</option>
            <option value="freelance">عمل حر</option>
            <option value="internship">تدريب</option>
        </select>
        @error('sectionData.employment_type')
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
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
            <label class="block text-sm font-semibold text-gray-700 mb-2">تاريخ النهاية</label>
            <input type="date" wire:model="sectionData.end_date"
                   :disabled="sectionData.is_current"
                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all disabled:bg-gray-100 disabled:cursor-not-allowed">
            @error('sectionData.end_date')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <!-- Currently Working -->
    <div class="flex items-center">
        <input type="checkbox" wire:model="sectionData.is_current" id="is_current"
               class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
        <label for="is_current" class="mr-2 text-sm font-medium text-gray-700">
            ما زلت أعمل في هذه الوظيفة
        </label>
    </div>

    <!-- Description -->
    <div>
        <label class="block text-sm font-semibold text-gray-700 mb-2">
            وصف الوظيفة والمسؤوليات
        </label>
        <textarea wire:model="sectionData.description" rows="4"
                  class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all resize-none"
                  placeholder="اكتب وصفاً موجزاً عن مسؤولياتك ومهامك في هذه الوظيفة..."></textarea>
        @error('sectionData.description')
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
        <p class="mt-1 text-xs text-gray-500">يمكنك استخدام النقاط في الأسفل لتفصيل الإنجازات</p>
    </div>

    <!-- Achievements -->
    <div class="pt-4 border-t border-gray-200">
        <div class="flex items-center justify-between mb-3">
            <label class="block text-sm font-semibold text-gray-700 flex items-center">
                <svg class="w-5 h-5 ml-2 text-yellow-500" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                </svg>
                الإنجازات الرئيسية (اختياري)
            </label>
            <button type="button" wire:click="addAchievement"
                    class="px-3 py-1 text-sm bg-blue-50 text-blue-600 rounded-lg hover:bg-blue-100 transition-colors flex items-center">
                <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                </svg>
                إضافة إنجاز
            </button>
        </div>

        @if(isset($sectionData['achievements']) && count($sectionData['achievements']) > 0)
            <div class="space-y-3">
                @foreach($sectionData['achievements'] as $index => $achievement)
                    <div class="flex items-start space-x-2 space-x-reverse">
                        <div class="flex-1">
                            <input type="text" wire:model="sectionData.achievements.{{ $index }}"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all"
                                   placeholder="مثال: زيادة الإنتاجية بنسبة 40٪ من خلال تحسين العمليات">
                            @error('sectionData.achievements.' . $index)
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        <button type="button" wire:click="removeAchievement({{ $index }})"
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
                <p class="mt-2 text-sm text-gray-500">اضغط على "إضافة إنجاز" لإضافة إنجازاتك الرئيسية</p>
            </div>
        @endif
    </div>

    <!-- Tips -->
    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
        <div class="flex items-start space-x-2 space-x-reverse">
            <svg class="w-5 h-5 text-blue-600 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
            </svg>
            <div>
                <p class="text-sm font-medium text-blue-900">نصائح لكتابة خبرة عملية مميزة:</p>
                <ul class="mt-2 text-xs text-blue-800 space-y-1 list-disc list-inside">
                    <li>ركز على الإنجازات القابلة للقياس بالأرقام</li>
                    <li>استخدم أفعال قوية مثل: طوّرت، أدرت، نفذت، حسّنت</li>
                    <li>اذكر التقنيات والأدوات التي استخدمتها</li>
                    <li>وضح التأثير الذي أحدثته في الشركة أو الفريق</li>
                </ul>
            </div>
        </div>
    </div>
</div>
