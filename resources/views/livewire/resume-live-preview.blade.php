<div class="bg-white rounded-lg shadow-lg overflow-hidden" style="transform: scale(0.8); transform-origin: top;">
    <div class="p-8 max-w-4xl mx-auto">
        <!-- Use the selected template for preview -->
        @if($resume->template)
            @include($resume->template->blade_view, [
                'resume' => $resume,
                'personalInfo' => $personalInfo,
                'experiences' => $experiences,
                'educations' => $educations,
                'skills' => $skills,
                'languages' => $languages,
                'certificates' => $certificates,
                'withWatermark' => false,
            ])
        @else
            <!-- Default Preview if no template -->
            <div class="text-center py-12">
                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                <p class="mt-2 text-sm text-gray-500">اختر قالباً لمعاينة السيرة الذاتية</p>
            </div>
        @endif
    </div>
</div>

<script>
    // Auto-refresh preview when sections change
    Livewire.on('sectionAdded', () => {
        setTimeout(() => {
            window.Livewire.find('{{ $this->getId() }}').call('$refresh');
        }, 500);
    });
</script>
