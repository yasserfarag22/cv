<div class="space-y-6">
    <!-- Summary Section -->
    <div class="bg-gray-50 rounded-lg p-6">
        <h3 class="text-lg font-semibold mb-3">النبذة التعريفية</h3>
        <form wire:submit.prevent="saveSummary">
            <textarea wire:model.defer="summary"
                      rows="4"
                      class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500"
                      placeholder="اكتب نبذة مختصرة عن خبراتك ومهاراتك..."></textarea>
            <div class="mt-2 flex justify-end">
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 text-sm">
                    حفظ
                </button>
            </div>
        </form>
    </div>

    <!-- Sections -->
    @foreach($sections as $section)
        <div class="bg-gray-50 rounded-lg p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold">{{ $section->type_label }}</h3>
                <button wire:click="editSection({{ $section->id }})" class="text-blue-600 hover:text-blue-700 text-sm">
                    تعديل
                </button>
            </div>

            <!-- Display Section Content -->
            @if($section->section_type === 'personal_info')
                <div class="space-y-2 text-sm">
                    <p><strong>الاسم:</strong> {{ $section->sectionable->full_name }}</p>
                    <p><strong>البريد:</strong> {{ $section->sectionable->email }}</p>
                    @if($section->sectionable->phone)
                        <p><strong>الهاتف:</strong> {{ $section->sectionable->phone }}</p>
                    @endif
                    @if($section->sectionable->location)
                        <p><strong>الموقع:</strong> {{ $section->sectionable->location }}</p>
                    @endif
                </div>

            @elseif($section->section_type === 'experience')
                <div class="space-y-2 text-sm">
                    <p class="font-semibold">{{ $section->sectionable->job_title }}</p>
                    <p class="text-gray-600">{{ $section->sectionable->company }}</p>
                    <p class="text-gray-500 text-xs">{{ $section->sectionable->formatted_date_range }}</p>
                    @if($section->sectionable->description)
                        <p class="mt-2">{{ $section->sectionable->description }}</p>
                    @endif
                </div>

            @elseif($section->section_type === 'education')
                <div class="space-y-2 text-sm">
                    <p class="font-semibold">{{ $section->sectionable->full_title }}</p>
                    <p class="text-gray-600">{{ $section->sectionable->institution }}</p>
                    <p class="text-gray-500 text-xs">{{ $section->sectionable->formatted_date_range }}</p>
                </div>

            @elseif($section->section_type === 'skill')
                <div class="inline-block px-3 py-1 bg-blue-100 text-blue-800 rounded-full text-sm">
                    {{ $section->sectionable->name }} - {{ $section->sectionable->level_label }}
                </div>

            @elseif($section->section_type === 'language')
                <div class="space-y-1 text-sm">
                    <p><strong>{{ $section->sectionable->name }}</strong> - {{ $section->sectionable->proficiency_label }}</p>
                </div>

            @elseif($section->section_type === 'certificate')
                <div class="space-y-2 text-sm">
                    <p class="font-semibold">{{ $section->sectionable->name }}</p>
                    <p class="text-gray-600">{{ $section->sectionable->issuing_organization }}</p>
                    <p class="text-gray-500 text-xs">{{ $section->sectionable->issue_date->format('Y') }}</p>
                </div>
            @endif

            <!-- Edit Form (shown when editing) -->
            @if($editingSection === $section->id)
                <div class="mt-4 p-4 bg-white rounded-lg border-2 border-blue-200">
                    <p class="text-sm text-gray-600 mb-2">يمكنك تعديل هذا القسم من الشريط الجانبي</p>
                    <button wire:click="cancelEdit" class="text-sm text-blue-600 hover:text-blue-700">
                        إغلاق
                    </button>
                </div>
            @endif
        </div>
    @endforeach

    @if($sections->isEmpty())
        <div class="text-center py-12 bg-gray-50 rounded-lg">
            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
            </svg>
            <h3 class="mt-2 text-sm font-medium text-gray-900">ابدأ بإضافة أقسام</h3>
            <p class="mt-1 text-sm text-gray-500">استخدم الزر "إضافة قسم" من الشريط الجانبي</p>
        </div>
    @endif
</div>
