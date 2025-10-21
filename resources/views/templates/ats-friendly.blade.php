<div class="bg-white p-12" style="font-family: 'Cairo', sans-serif; max-width: 210mm; min-height: 297mm; margin: 0 auto; line-height: 1.6;">
    @php
        $primaryColor = '#374151';
    @endphp

        <!-- Header - Simple Text Only -->
    <div class="mb-6 text-center">
        <h1 class="text-4xl font-bold mb-2" style="color: {{ $primaryColor }}">
            {{ $personalInfo->full_name }}
        </h1>
        @if($resume->job_title)
            <p class="text-xl mb-3" style="color: {{ $primaryColor }}">
                {{ $resume->job_title }}
            </p>
        @endif

        <div class="text-sm text-gray-700">
            @if($personalInfo->email)
                {{ $personalInfo->email }}
            @endif
            @if($personalInfo->phone)
                {{ $personalInfo->phone ? ' | ' . $personalInfo->phone : '' }}
            @endif
            @if($personalInfo->city || $personalInfo->country)
                {{ ($personalInfo->city || $personalInfo->country) ? ' | ' . implode('، ', array_filter([$personalInfo->city, $personalInfo->country])) : '' }}
            @endif
        </div>
    </div>

    <div style="border-top: 2px solid {{ $primaryColor }}; padding-top: 20px;">
        <!-- PROFESSIONAL SUMMARY -->
        @if($resume->summary)
            <div class="mb-6">
                <h2 class="text-lg font-bold mb-2 uppercase" style="color: {{ $primaryColor }}">
                    PROFESSIONAL SUMMARY | النبذة المهنية
                </h2>
                <p class="text-gray-700">{{ $resume->summary }}</p>
            </div>
        @endif

        <!-- WORK EXPERIENCE -->
        @if($experiences && $experiences->count() > 0)
            <div class="mb-6">
                <h2 class="text-lg font-bold mb-3 uppercase" style="color: {{ $primaryColor }}">
                    WORK EXPERIENCE | الخبرات العملية
                </h2>
                @foreach($experiences as $experience)
                    <div class="mb-4">
                        <p class="font-bold text-base">{{ $experience->job_title }}</p>
                        <p class="font-semibold">{{ $experience->company }}</p>
                        <p class="text-sm text-gray-600 mb-2">
                            {{ \Carbon\Carbon::parse($experience->start_date)->format('m/Y') }} -
                            {{ $experience->is_current ? 'Present' : \Carbon\Carbon::parse($experience->end_date)->format('m/Y') }}
                        </p>

                        @if($experience->description)
                            <p class="text-sm mb-2">{{ $experience->description }}</p>
                        @endif

                        @if(isset($experience->achievements) && count($experience->achievements) > 0)
                            @foreach($experience->achievements as $achievement)
                                @if($achievement)
                                    <p class="text-sm mb-1">• {{ $achievement }}</p>
                                @endif
                            @endforeach
                        @endif
                    </div>
                @endforeach
            </div>
        @endif

        <!-- EDUCATION -->
        @if($educations && $educations->count() > 0)
            <div class="mb-6">
                <h2 class="text-lg font-bold mb-3 uppercase" style="color: {{ $primaryColor }}">
                    EDUCATION | التعليم
                </h2>
                @foreach($educations as $education)
                    <div class="mb-3">
                        <p class="font-bold">{{ $education->degree }} in {{ $education->field_of_study }}</p>
                        <p class="font-semibold">{{ $education->institution }}</p>
                        <p class="text-sm text-gray-600">
                            {{ \Carbon\Carbon::parse($education->start_date)->format('Y') }} -
                            {{ $education->is_current ? 'Present' : \Carbon\Carbon::parse($education->end_date)->format('Y') }}
                            @if($education->grade)
                                | {{ $education->grade }}
                            @endif
                        </p>
                    </div>
                @endforeach
            </div>
        @endif

        <!-- SKILLS -->
        @if($skills && $skills->count() > 0)
            <div class="mb-6">
                <h2 class="text-lg font-bold mb-3 uppercase" style="color: {{ $primaryColor }}">
                    SKILLS | المهارات
                </h2>
                <p class="text-sm">
                    @foreach($skills as $index => $skill)
                        {{ $skill->name }}{{ $index < $skills->count() - 1 ? ' • ' : '' }}
                    @endforeach
                </p>
            </div>
        @endif

        <!-- LANGUAGES -->
        @if($languages && $languages->count() > 0)
            <div class="mb-6">
                <h2 class="text-lg font-bold mb-3 uppercase" style="color: {{ $primaryColor }}">
                    LANGUAGES | اللغات
                </h2>
                <p class="text-sm">
                    @foreach($languages as $language)
                        @php
                            $proficiencyText = match($language->proficiency) {
                                'native' => 'Native',
                                'full_professional' => 'Full Professional',
                                'professional' => 'Professional',
                                'limited' => 'Limited Working',
                                default => 'Elementary'
                            };
                        @endphp
                        {{ $language->name }} ({{ $proficiencyText }}){{ !$loop->last ? ' • ' : '' }}
                    @endforeach
                </p>
            </div>
        @endif

        <!-- CERTIFICATIONS -->
        @if($certificates && $certificates->count() > 0)
            <div class="mb-6">
                <h2 class="text-lg font-bold mb-3 uppercase" style="color: {{ $primaryColor }}">
                    CERTIFICATIONS | الشهادات
                </h2>
                @foreach($certificates as $certificate)
                    <div class="mb-2">
                        <p class="font-bold text-sm">{{ $certificate->name }}</p>
                        <p class="text-sm">
                            {{ $certificate->issuing_organization }} |
                            {{ \Carbon\Carbon::parse($certificate->issue_date)->format('Y') }}
                            @if($certificate->credential_id)
                                | Credential ID: {{ $certificate->credential_id }}
                            @endif
                        </p>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>

<style>
    /* ATS-Friendly Styles - No complex formatting */
    * {
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
    }
</style>
