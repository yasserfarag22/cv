<!-- Language Form -->
<div class="space-y-5">
    <!-- Language Name -->
    <div>
        <label class="block text-sm font-semibold text-gray-700 mb-2">
            اسم اللغة <span class="text-red-500">*</span>
        </label>
        <input type="text" wire:model="sectionData.name"
               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all"
               placeholder="مثال: العربية، الإنجليزية، الفرنسية">
        @error('sectionData.name')
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <!-- Proficiency Level -->
    <div>
        <label class="block text-sm font-semibold text-gray-700 mb-2">
            مستوى الإتقان <span class="text-red-500">*</span>
        </label>
        <div class="space-y-3">
            <label class="flex items-center p-4 border-2 border-gray-200 rounded-lg cursor-pointer hover:bg-gray-50 transition-all"
                   :class="sectionData.proficiency === 'elementary' ? 'border-blue-500 bg-blue-50' : ''">
                <input type="radio" wire:model="sectionData.proficiency" value="elementary"
                       class="w-4 h-4 text-blue-600 border-gray-300 focus:ring-blue-500">
                <div class="mr-3 flex-1">
                    <p class="font-semibold text-gray-900">مبتدئ (Elementary)</p>
                    <p class="text-xs text-gray-500">معرفة محدودة، قادر على التعبير عن احتياجات أساسية</p>
                </div>
            </label>

            <label class="flex items-center p-4 border-2 border-gray-200 rounded-lg cursor-pointer hover:bg-gray-50 transition-all"
                   :class="sectionData.proficiency === 'limited' ? 'border-blue-500 bg-blue-50' : ''">
                <input type="radio" wire:model="sectionData.proficiency" value="limited"
                       class="w-4 h-4 text-blue-600 border-gray-300 focus:ring-blue-500">
                <div class="mr-3 flex-1">
                    <p class="font-semibold text-gray-900">محدود (Limited Working)</p>
                    <p class="text-xs text-gray-500">قادر على إجراء محادثات بسيطة والتعامل مع مواقف يومية</p>
                </div>
            </label>

            <label class="flex items-center p-4 border-2 border-gray-200 rounded-lg cursor-pointer hover:bg-gray-50 transition-all"
                   :class="sectionData.proficiency === 'professional' ? 'border-blue-500 bg-blue-50' : ''">
                <input type="radio" wire:model="sectionData.proficiency" value="professional"
                       class="w-4 h-4 text-blue-600 border-gray-300 focus:ring-blue-500">
                <div class="mr-3 flex-1">
                    <p class="font-semibold text-gray-900">احترافي (Professional Working)</p>
                    <p class="text-xs text-gray-500">قادر على التواصل بفعالية في بيئة العمل</p>
                </div>
            </label>

            <label class="flex items-center p-4 border-2 border-gray-200 rounded-lg cursor-pointer hover:bg-gray-50 transition-all"
                   :class="sectionData.proficiency === 'full_professional' ? 'border-blue-500 bg-blue-50' : ''">
                <input type="radio" wire:model="sectionData.proficiency" value="full_professional"
                       class="w-4 h-4 text-blue-600 border-gray-300 focus:ring-blue-500">
                <div class="mr-3 flex-1">
                    <p class="font-semibold text-gray-900">إتقان كامل (Full Professional)</p>
                    <p class="text-xs text-gray-500">إتقان كامل في جميع المواقف المهنية والاجتماعية</p>
                </div>
            </label>

            <label class="flex items-center p-4 border-2 border-gray-200 rounded-lg cursor-pointer hover:bg-gray-50 transition-all"
                   :class="sectionData.proficiency === 'native' ? 'border-blue-500 bg-blue-50' : ''">
                <input type="radio" wire:model="sectionData.proficiency" value="native"
                       class="w-4 h-4 text-blue-600 border-gray-300 focus:ring-blue-500">
                <div class="mr-3 flex-1">
                    <p class="font-semibold text-gray-900">لغة أم (Native)</p>
                    <p class="text-xs text-gray-500">اللغة الأم أو مستوى مماثل لها</p>
                </div>
            </label>
        </div>
        @error('sectionData.proficiency')
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <!-- Visual Indicator -->
    <div class="pt-4 border-t border-gray-200">
        <p class="text-sm font-medium text-gray-700 mb-3">مستوى الإتقان:</p>
        <div class="flex items-center space-x-1 space-x-reverse">
            @php
                $levels = ['elementary' => 1, 'limited' => 2, 'professional' => 3, 'full_professional' => 4, 'native' => 5];
                $currentLevel = $levels[$sectionData['proficiency'] ?? 'professional'] ?? 3;
            @endphp
            @for($i = 1; $i <= 5; $i++)
                <div class="flex-1 h-3 rounded-full {{ $i <= $currentLevel ? 'bg-gradient-to-r from-indigo-500 to-indigo-600' : 'bg-gray-200' }} transition-all duration-300"></div>
            @endfor
        </div>
    </div>

    <!-- Tips -->
    <div class="bg-indigo-50 border border-indigo-200 rounded-lg p-4">
        <div class="flex items-start space-x-2 space-x-reverse">
            <svg class="w-5 h-5 text-indigo-600 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
            </svg>
            <div>
                <p class="text-sm font-medium text-indigo-900">نصائح حول مستويات اللغة:</p>
                <ul class="mt-2 text-xs text-indigo-800 space-y-1 list-disc list-inside">
                    <li>استخدم الإطار الأوروبي المرجعي (CEFR) إذا كنت تعرف مستواك</li>
                    <li>كن صادقاً في تقييم مستواك اللغوي</li>
                    <li>أضف شهادات اللغة في قسم الشهادات إن وجدت</li>
                </ul>
            </div>
        </div>
    </div>
</div>
