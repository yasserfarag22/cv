<div class="space-y-2">
    @forelse($sections as $section)
        <div class="group relative bg-gray-50 rounded-lg p-3 hover:bg-gray-100 transition-colors {{ $section['is_visible'] ? '' : 'opacity-50' }}">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-2 space-x-reverse flex-1">
                    <!-- Drag Handle -->
                    <svg class="w-4 h-4 text-gray-400 cursor-move" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M10 6a2 2 0 110-4 2 2 0 010 4zM10 12a2 2 0 110-4 2 2 0 010 4zM10 18a2 2 0 110-4 2 2 0 010 4z"/>
                    </svg>

                    <div class="flex-1">
                        <p class="text-sm font-medium text-gray-900">
                            {{ $section['type_label'] ?? 'قسم' }}
                        </p>
                        @if(isset($section['sectionable']))
                            <p class="text-xs text-gray-500">
                                @if($section['section_type'] === 'personal_info')
                                    {{ $section['sectionable']['full_name'] ?? '' }}
                                @elseif($section['section_type'] === 'experience')
                                    {{ $section['sectionable']['job_title'] ?? '' }}
                                @elseif($section['section_type'] === 'education')
                                    {{ $section['sectionable']['degree'] ?? '' }}
                                @elseif($section['section_type'] === 'skill')
                                    {{ $section['sectionable']['name'] ?? '' }}
                                @elseif($section['section_type'] === 'language')
                                    {{ $section['sectionable']['name'] ?? '' }}
                                @elseif($section['section_type'] === 'certificate')
                                    {{ $section['sectionable']['name'] ?? '' }}
                                @endif
                            </p>
                        @endif
                    </div>
                </div>

                <!-- Actions -->
                <div class="flex items-center space-x-1 space-x-reverse opacity-0 group-hover:opacity-100 transition-opacity">
                    <!-- Visibility Toggle -->
                    <button wire:click="toggleVisibility({{ $section['id'] }})"
                            class="p-1 text-gray-400 hover:text-gray-600"
                            title="{{ $section['is_visible'] ? 'إخفاء' : 'إظهار' }}">
                        @if($section['is_visible'])
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                        @else
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                            </svg>
                        @endif
                    </button>

                    <!-- Move Up -->
                    <button wire:click="moveUp({{ $section['id'] }})"
                            class="p-1 text-gray-400 hover:text-gray-600"
                            title="تحريك لأعلى">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7"/>
                        </svg>
                    </button>

                    <!-- Move Down -->
                    <button wire:click="moveDown({{ $section['id'] }})"
                            class="p-1 text-gray-400 hover:text-gray-600"
                            title="تحريك لأسفل">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>

                    <!-- Delete -->
                    <button wire:click="deleteSection({{ $section['id'] }})"
                            wire:confirm="هل أنت متأكد من حذف هذا القسم؟"
                            class="p-1 text-red-400 hover:text-red-600"
                            title="حذف">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    @empty
        <div class="text-center py-8">
            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
            </svg>
            <p class="mt-2 text-sm text-gray-500">لا توجد أقسام بعد</p>
            <p class="text-xs text-gray-400 mt-1">ابدأ بإضافة أقسام لسيرتك الذاتية</p>
        </div>
    @endforelse
</div>
