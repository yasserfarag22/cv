<div class="bg-white p-10" style="font-family: 'Cairo', sans-serif; max-width: 210mm; min-height: 297mm; margin: 0 auto;">
    @php
        $primaryColor = '#3b82f6';
        $secondaryColor = '#1e40af';
    @endphp

        <!-- Header -->
    <div class="text-center mb-8 pb-6 border-b-2" style="border-color: {{ $primaryColor }}">
        <h1 class="text-5xl font-bold mb-2" style="color: {{ $primaryColor }}">
            {{ $personalInfo->full_name }}
        </h1>
        @if($resume->job_title)
            <h2 class="text-2xl text-gray-600 font-semibold mb-4">
                {{ $resume->job_title }}
            </h2>
        @endif

        <div class="flex flex-wrap justify-center gap-4 text-sm text-gray-700">
            @if($personalInfo->email)
                <span>✉️ {{ $personalInfo->email }}</span>
            @endif
            @if($personalInfo->phone)
                <span>📱 {{ $personalInfo->phone }}</span>
            @endif
            @if($personalInfo->city || $personalInfo->country)
                <span>📍 {{ implode('، ', array_filter([$personalInfo->city, $personalInfo->country])) }}</span>
            @endif
        </div>
    </div>

    <!-- Summary -->
    @if($resume->summary)
        <div class="mb-6">
            <h3 class="text-xl font-bold mb-3 text-center" style="color: {{ $primaryColor }}">
                ━━━ الملف الشخصي ━━━
            </h3>
            <p class="text-gray-700 text-center leading-relaxed">{{ $resume->summary }}</p>
        </div>
    @endif

    <!-- Experience -->
    @if($experiences && $experiences->count() > 0)
        <div class="mb-6">
            <h3 class="text-xl font-bold mb-4 text-center pb-2 border-b" style="color: {{ $primaryColor }}">
                ━━━ الخبرات العملية ━━━
            </h3>
            @foreach($experiences as $experience)
                <div class="mb-4">
                    <div class="flex justify-between items-start mb-1">
                        <div>
                            <h4 class="text-lg font-bold text-gray-900">{{ $experience->job_title }}</h4>
                            <p class="text-base font-semibold" style="color: {{ $secondaryColor }}">
                                {{ $experience->company }}
                            </p>
                        </div>
                        <div class="text-sm text-gray-600 text-left">
                            {{ \Carbon\Carbon::parse($experience->start_date)->format('Y/m') }} -
                            {{ $experience->is_current ? 'حتى الآن' : \Carbon\Carbon::parse($experience->end_date)->format('Y/m') }}
                        </div>
                    </div>
                    @if($experience->description)
                        <p class="text-gray-700 text-sm mb-2">{{ $experience->description }}</p>
                    @endif
                    @if(isset($experience->achievements) && count($experience->achievements) > 0)
                        <ul class="list-disc list-inside text-sm text-gray-700 space-y-1">
                            @foreach($experience->achievements as $achievement)
                                @if($achievement)
                                    <li>{{ $achievement }}</li>
                                @endif
                            @endforeach
                        </ul>
                    @endif
                </div>
            @endforeach
        </div>
    @endif

    <!-- Education -->
    @if($educations && $educations->count() > 0)
        <div class="mb-6">
            <h3 class="text-xl font-bold mb-4 text-center pb-2 border-b" style="color: {{ $primaryColor }}">
                ━━━ التعليم ━━━
            </h3>
            @foreach($educations as $education)
                <div class="mb-3">
                    <div class="flex justify-between items-start">
                        <div>
                            <h4 class="text-base font-bold text-gray-900">
                                {{ $education->degree }} - {{ $education->field_of_study }}
                            </h4>
                            <p class="text-sm font-semibold" style="color: {{ $secondaryColor }}">
                                {{ $education->institution }}
                            </p>
                        </div>
                        <div class="text-sm text-gray-600">
                            {{ \Carbon\Carbon::parse($education->start_date)->format('Y') }} -
                            {{ $education->is_current ? 'حتى الآن' : \Carbon\Carbon::parse($education->end_date)->format('Y') }}
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    <!-- Skills & Languages -->
    <div class="grid grid-cols-2 gap-6">
        @if($skills && $skills->count() > 0)
            <div>
                <h3 class="text-xl font-bold mb-3 text-center pb-2 border-b" style="color: {{ $primaryColor }}">
                    ━━━ المهارات ━━━
                </h3>
                <div class="flex flex-wrap gap-2">
                    @foreach($skills->take(10) as $skill)
                        <span class="px-3 py-1 text-sm font-medium rounded-full"
                              style="background-color: {{ $primaryColor }}20; color: {{ $primaryColor }}">
                            {{ $skill->name }}
                        </span>
                    @endforeach
                </div>
            </div>
        @endif

        @if($languages && $languages->count() > 0)
            <div>
                <h3 class="text-xl font-bold mb-3 text-center pb-2 border-b" style="color: {{ $primaryColor }}">
                    ━━━ اللغات ━━━
                </h3>
                <div class="space-y-2">
                    @foreach($languages as $language)
                        <div class="flex justify-between items-center">
                            <span class="text-sm font-semibold">{{ $language->name }}</span>
                            <span class="text-xs text-gray-600">
                                @switch($language->proficiency)
                                    @case('native') لغة أم @break
                                    @case('full_professional') إتقان كامل @break
                                    @case('professional') احترافي @break
                                    @case('limited') محدود @break
                                    @default مبتدئ
                                @endswitch
                            </span>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>

    <!-- Certificates -->
    @if($certificates && $certificates->count() > 0)
        <div class="mt-6">
            <h3 class="text-xl font-bold mb-3 text-center pb-2 border-b" style="color: {{ $primaryColor }}">
                ━━━ الشهادات ━━━
            </h3>
            <div class="grid grid-cols-2 gap-3">
                @foreach($certificates as $certificate)
                    <div class="text-sm">
                        <p class="font-bold text-gray-900">{{ $certificate->name }}</p>
                        <p class="text-xs" style="color: {{ $secondaryColor }}">{{ $certificate->issuing_organization }}</p>
                        <p class="text-xs text-gray-600">{{ \Carbon\Carbon::parse($certificate->issue_date)->format('Y') }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>
