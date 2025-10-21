<div>
    <!-- Trigger Button -->
    <button wire:click="openModal" class="w-full px-4 py-3 bg-gradient-to-r from-blue-600 to-blue-700 text-white rounded-lg hover:from-blue-700 hover:to-blue-800 text-sm font-medium shadow-md transition-all duration-200 flex items-center justify-center space-x-2 space-x-reverse">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
        </svg>
        <span>إضافة قسم جديد</span>
    </button>

    <!-- Modal -->
    @if($showModal)
        <div class="fixed inset-0 z-50 overflow-y-auto" x-data="{ show: @entangle('showModal') }" style="direction: rtl;">
            <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
                <!-- Background Overlay -->
                <div class="fixed inset-0 transition-opacity bg-gray-900 bg-opacity-75" wire:click="closeModal"></div>

                <!-- Modal Panel -->
                <div class="inline-block align-bottom bg-white rounded-2xl text-right overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-4xl sm:w-full">
                    <!-- Header -->
                    <div class="bg-gradient-to-r from-blue-600 to-blue-700 px-6 py-4">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center space-x-3 space-x-reverse">
                                <div class="bg-white bg-opacity-20 rounded-lg p-2">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                                    </svg>
                                </div>
                                <h3 class="text-xl font-bold text-white">
                                    {{ $selectedType ? 'إضافة ' . $this->getSectionLabel($selectedType) : 'إضافة قسم جديد' }}
                                </h3>
                            </div>
                            <button wire:click="closeModal" class="text-white hover:text-gray-200 transition-colors">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <div class="bg-white px-6 py-6 max-h-[calc(100vh-200px)] overflow-y-auto">
                        <!-- Step 1: Select Section Type -->
                        @if(!$selectedType)
                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                                <!-- Personal Info -->
                                <button wire:click="selectType('personal_info')" class="group p-6 border-2 border-gray-200 rounded-xl hover:border-blue-500 hover:bg-blue-50 transition-all duration-200 text-right transform hover:scale-105">
                                    <div class="flex flex-col items-center text-center space-y-3">
                                        <div class="bg-blue-100 group-hover:bg-blue-200 rounded-full p-4 transition-colors">
                                            <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                            </svg>
                                        </div>
                                        <div>
                                            <p class="font-bold text-gray-900">المعلومات الشخصية</p>
                                            <p class="text-xs text-gray-500 mt-1">الاسم، البريد، الهاتف، العنوان</p>
                                        </div>
                                    </div>
                                </button>

                                <!-- Experience -->
                                <button wire:click="selectType('experience')" class="group p-6 border-2 border-gray-200 rounded-xl hover:border-green-500 hover:bg-green-50 transition-all duration-200 text-right transform hover:scale-105">
                                    <div class="flex flex-col items-center text-center space-y-3">
                                        <div class="bg-green-100 group-hover:bg-green-200 rounded-full p-4 transition-colors">
                                            <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                            </svg>
                                        </div>
                                        <div>
                                            <p class="font-bold text-gray-900">الخبرات العملية</p>
                                            <p class="text-xs text-gray-500 mt-1">الوظائف والخبرات السابقة</p>
                                        </div>
                                    </div>
                                </button>

                                <!-- Education -->
                                <button wire:click="selectType('education')" class="group p-6 border-2 border-gray-200 rounded-xl hover:border-purple-500 hover:bg-purple-50 transition-all duration-200 text-right transform hover:scale-105">
                                    <div class="flex flex-col items-center text-center space-y-3">
                                        <div class="bg-purple-100 group-hover:bg-purple-200 rounded-full p-4 transition-colors">
                                            <svg class="w-8 h-8 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/>
                                            </svg>
                                        </div>
                                        <div>
                                            <p class="font-bold text-gray-900">التعليم</p>
                                            <p class="text-xs text-gray-500 mt-1">الدرجات العلمية والمؤهلات</p>
                                        </div>
                                    </div>
                                </button>

                                <!-- Skills -->
                                <button wire:click="selectType('skill')" class="group p-6 border-2 border-gray-200 rounded-xl hover:border-yellow-500 hover:bg-yellow-50 transition-all duration-200 text-right transform hover:scale-105">
                                    <div class="flex flex-col items-center text-center space-y-3">
                                        <div class="bg-yellow-100 group-hover:bg-yellow-200 rounded-full p-4 transition-colors">
                                            <svg class="w-8 h-8 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>
                                            </svg>
                                        </div>
                                        <div>
                                            <p class="font-bold text-gray-900">المهارات</p>
                                            <p class="text-xs text-gray-500 mt-1">المهارات التقنية والشخصية</p>
                                        </div>
                                    </div>
                                </button>

                                <!-- Languages -->
                                <button wire:click="selectType('language')" class="group p-6 border-2 border-gray-200 rounded-xl hover:border-indigo-500 hover:bg-indigo-50 transition-all duration-200 text-right transform hover:scale-105">
                                    <div class="flex flex-col items-center text-center space-y-3">
                                        <div class="bg-indigo-100 group-hover:bg-indigo-200 rounded-full p-4 transition-colors">
                                            <svg class="w-8 h-8 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5h12M9 3v2m1.048 9.5A18.022 18.022 0 016.412 9m6.088 9h7M11 21l5-10 5 10M12.751 5C11.783 10.77 8.07 15.61 3 18.129"/>
                                            </svg>
                                        </div>
                                        <div>
                                            <p class="font-bold text-gray-900">اللغات</p>
                                            <p class="text-xs text-gray-500 mt-1">اللغات التي تجيدها</p>
                                        </div>
                                    </div>
                                </button>

                                <!-- Certificates -->
                                <button wire:click="selectType('certificate')" class="group p-6 border-2 border-gray-200 rounded-xl hover:border-red-500 hover:bg-red-50 transition-all duration-200 text-right transform hover:scale-105">
                                    <div class="flex flex-col items-center text-center space-y-3">
                                        <div class="bg-red-100 group-hover:bg-red-200 rounded-full p-4 transition-colors">
                                            <svg class="w-8 h-8 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/>
                                            </svg>
                                        </div>
                                        <div>
                                            <p class="font-bold text-gray-900">الشهادات</p>
                                            <p class="text-xs text-gray-500 mt-1">الشهادات والدورات التدريبية</p>
                                        </div>
                                    </div>
                                </button>
                            </div>
                        @endif

                        <!-- Step 2: Fill Section Data -->
                        @if($selectedType)
                            <div>
                                <!-- Back Button -->
                                <button wire:click="backToTypeSelection" class="mb-4 flex items-center space-x-2 space-x-reverse text-gray-600 hover:text-gray-900 transition-colors">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                                    </svg>
                                    <span class="text-sm">العودة لاختيار نوع القسم</span>
                                </button>

                                <form wire:submit.prevent="addSection" class="space-y-5">
                                    @if($selectedType === 'personal_info')
                                        @include('livewire.sections.personal-info-form')
                                    @elseif($selectedType === 'experience')
                                        @include('livewire.sections.experience-form')
                                    @elseif($selectedType === 'education')
                                        @include('livewire.sections.education-form')
                                    @elseif($selectedType === 'skill')
                                        @include('livewire.sections.skill-form')
                                    @elseif($selectedType === 'language')
                                        @include('livewire.sections.language-form')
                                    @elseif($selectedType === 'certificate')
                                        @include('livewire.sections.certificate-form')
                                    @endif

                                    <!-- Form Actions -->
                                    <div class="flex justify-end space-x-3 space-x-reverse pt-6 border-t border-gray-200">
                                        <button type="button" wire:click="closeModal" class="px-6 py-3 text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200 font-medium transition-colors">
                                            إلغاء
                                        </button>
                                        <button type="submit" class="px-8 py-3 bg-gradient-to-r from-blue-600 to-blue-700 text-white rounded-lg hover:from-blue-700 hover:to-blue-800 font-semibold shadow-md transition-all duration-200 flex items-center space-x-2 space-x-reverse">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                            </svg>
                                            <span>إضافة القسم</span>
                                        </button>
                                    </div>
                                </form>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>

@push('scripts')
    <script>
        // Helper function in component
        window.getSectionLabel = function(type) {
            const labels = {
                'personal_info': 'المعلومات الشخصية',
                'experience': 'خبرة عملية',
                'education': 'مؤهل تعليمي',
                'skill': 'مهارة',
                'language': 'لغة',
                'certificate': 'شهادة'
            };
            return labels[type] || 'قسم';
        };
    </script>
@endpush
