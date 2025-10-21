<div class="bg-gray-900 text-gray-100" style="font-family: 'Cairo', sans-serif; max-width: 210mm; min-height: 297mm; margin: 0 auto;">
    @php
        $primaryColor = '#06b6d4';
        $secondaryColor = '#0891b2';
        $bgDark = '#1f2937';
    @endphp

        <!-- Header with Terminal Style -->
    <div class="p-8 relative overflow-hidden" style="background-color: {{ $bgDark }};">
        <!-- Terminal Window Decoration -->
        <div class="flex items-center space-x-2 space-x-reverse mb-6">
            <div class="w-3 h-3 rounded-full bg-red-500"></div>
            <div class="w-3 h-3 rounded-full bg-yellow-500"></div>
            <div class="w-3 h-3 rounded-full bg-green-500"></div>
            <span class="text-xs text-gray-500 mr-4 font-mono">resume.json</span>
        </div>

        <div class="font-mono">
            <p class="text-xs mb-2" style="color: {{ $primaryColor }}">
                <span class="text-gray-500">$</span> cat resume.json
            </p>
            <div class="mb-4">
                <span class="text-gray-500">{</span>
                <div class="pr-4">
                    <p class="mb-1">
                        <span style="color: {{ $primaryColor }}">"name"</span>:
                        <span class="text-white font-bold text-2xl">"{{ $personalInfo->full_name }}"</span>,
                    </p>
                    @if($resume->job_title)
                        <p class="mb-1">
                            <span style="color: {{ $primaryColor }}">"title"</span>:
                            <span class="text-white text-lg">"{{ $resume->job_title }}"</span>,
                        </p>
                    @endif
                    <p class="mb-1">
                        <span style="color: {{ $primaryColor }}">"contact"</span>: <span class="text-gray-500">{</span>
                    </p>
                    <div class="pr-4 text-sm">
                        @if($personalInfo->email)
                            <p><span style="color: {{ $secondaryColor }}">"email"</span>: "{{ $personalInfo->email }}"{{ $personalInfo->phone ? ',' : '' }}</p>
                        @endif
                        @if($personalInfo->phone)
                            <p><span style="color: {{ $secondaryColor }}">"phone"</span>: "{{ $personalInfo->phone }}"{{ ($personalInfo->city || $personalInfo->country) ? ',' : '' }}</p>
                        @endif
                        @if($personalInfo->city || $personalInfo->country)
                            <p><span style="color: {{ $secondaryColor }}">"location"</span>: "{{ implode(', ', array_filter([$personalInfo->city, $personalInfo->country])) }}"</p>
                        @endif
                    </div>
                    <p class="text-gray-500">}</p>
                </div>
                <span class="text-gray-500">}</span>
            </div>
        </div>

        <!-- Grid Pattern Background -->
        <div class="absolute inset-0 opacity-5" style="background-image: repeating-linear-gradient(0deg, transparent, transparent 20px, {{ $primaryColor }} 20px, {{ $primaryColor }} 21px), repeating-linear-gradient(90deg, transparent, transparent 20px, {{ $primaryColor }} 20px, {{ $primaryColor }} 21px);"></div>
    </div>

    <div class="p-8">
        <!-- Summary as Code Block -->
        @if($resume->summary)
            <div class="mb-6 p-5 rounded-lg" style="background-color: {{ $bgDark }};">
                <div class="flex items-center mb-3">
                    <span class="px-2 py-1 text-xs font-mono rounded mr-2" style="background-color: {{ $primaryColor }}; color: #000;">
                        README.md
                    </span>
                </div>
                <p class="text-sm leading-relaxed text-gray-300">{{ $resume->summary }}</p>
            </div>
        @endif

        <!-- Experience -->
        @if($experiences && $experiences->count() > 0)
            <div class="mb-6">
                <h2 class="text-xl font-bold mb-4 font-mono flex items-center" style="color: {{ $primaryColor }}">
                    <span class="text-gray-500 mr-2">//</span> work_experience
                </h2>

                @foreach($experiences as $experience)
                    <div class="mb-5 p-5 rounded-lg border-r-4" style="background-color: {{ $bgDark }}; border-color: {{ $primaryColor }};">
                        <div class="flex justify-between items-start mb-2">
                            <div>
                                <h3 class="text-lg font-bold font-mono" style="color: {{ $primaryColor }}">
                                    {{ $experience->job_title }}
                                </h3>
                                <p class="text-base font-semibold text-gray-300">{{ $experience->company }}</p>
                            </div>
                            <span class="px-3 py-1 text-xs font-mono rounded" style="background-color: {{ $primaryColor }}20; color: {{ $primaryColor }};">
                                {{ \Carbon\Carbon::parse($experience->start_date)->format('Y.m') }} -
                                {{ $experience->is_current ? 'current' : \Carbon\Carbon::parse($experience->end_date)->format('Y.m') }}
                            </span>
                        </div>

                        @if($experience->description)
                            <p class="text-sm text-gray-400 mb-3 font-mono">{{ $experience->description }}</p>
                        @endif

                        @if(isset($experience->achievements) && count($experience->achievements) > 0)
                            <div class="space-y-2">
                                @foreach($experience->achievements as $achievement)
                                    @if($achievement)
                                        <div class="flex items-start font-mono text-sm">
                                            <span class="text-green-500 mr-2">✓</span>
                                            <span class="text-gray-300">{{ $achievement }}</span>
                                        </div>
                                    @endif
                                @endforeach
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        @endif

        <!-- Skills as Code -->
        @if($skills && $skills->count() > 0)
            <div class="mb-6">
                <h2 class="text-xl font-bold mb-4 font-mono flex items-center" style="color: {{ $primaryColor }}">
                    <span class="text-gray-500 mr-2">//</span> technical_skills
                </h2>

                <div class="p-5 rounded-lg font-mono text-sm" style="background-color: {{ $bgDark }};">
                    <p class="text-gray-500 mb-2">const skills = {</p>
                    <div class="pr-4 space-y-3">
                        @php
                            $groupedSkills = $skills->groupBy('category');
                        @endphp
                        @foreach($groupedSkills as $category => $categorySkills)
                            <div>
                                <p class="mb-2">
                                    <span style="color: {{ $primaryColor }}">{{ $category }}</span>: [
                                </p>
                                <div class="pr-4">
                                    @foreach($categorySkills as $skill)
                                        <span class="inline-block px-3 py-1 rounded text-xs mb-2 mr-2"
                                              style="background-color: {{ $primaryColor }}20; color: {{ $primaryColor }};">
                                            "{{ $skill->name }}"{{ !$loop->last ? ',' : '' }}
                                        </span>
                                    @endforeach
                                </div>
                                <p>]{{ !$loop->last ? ',' : '' }}</p>
                            </div>
                        @endforeach
                    </div>
                    <p class="text-gray-500">}</p>
                </div>
            </div>
        @endif

        <!-- Education & Certificates Grid -->
        <div class="grid grid-cols-2 gap-6">
            <!-- Education -->
            @if($educations && $educations->count() > 0)
                <div>
                    <h2 class="text-xl font-bold mb-4 font-mono flex items-center" style="color: {{ $primaryColor }}">
                        <span class="text-gray-500 mr-2">//</span> education
                    </h2>

                    @foreach($educations as $education)
                        <div class="mb-4 p-4 rounded-lg" style="background-color: {{ $bgDark }};">
                            <h3 class="text-base font-bold font-mono" style="color: {{ $primaryColor }}">
                                {{ $education->degree }}
                            </h3>
                            <p class="text-sm text-gray-300">{{ $education->field_of_study }}</p>
                            <p class="text-sm text-gray-400">{{ $education->institution }}</p>
                            <p class="text-xs text-gray-500 font-mono mt-1">
                                {{ \Carbon\Carbon::parse($education->start_date)->format('Y') }}-{{ $education->is_current ? 'now' : \Carbon\Carbon::parse($education->end_date)->format('Y') }}
                            </p>
                        </div>
                    @endforeach
                </div>
            @endif

            <!-- Certificates -->
            @if($certificates && $certificates->count() > 0)
                <div>
                    <h2 class="text-xl font-bold mb-4 font-mono flex items-center" style="color: {{ $primaryColor }}">
                        <span class="text-gray-500 mr-2">//</span> certificates
                    </h2>

                    @foreach($certificates as $certificate)
                        <div class="mb-4 p-4 rounded-lg border" style="background-color: {{ $bgDark }}; border-color: {{ $primaryColor }}40;">
                            <h4 class="text-sm font-bold font-mono" style="color: {{ $primaryColor }}">
                                {{ $certificate->name }}
                            </h4>
                            <p class="text-xs text-gray-400">{{ $certificate->issuing_organization }}</p>
                            <p class="text-xs text-gray-500 font-mono">
                                {{ \Carbon\Carbon::parse($certificate->issue_date)->format('Y') }}
                                @if($certificate->credential_id)
                                    | ID: {{ $certificate->credential_id }}
                                @endif
                            </p>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- Languages -->
        @if($languages && $languages->count() > 0)
            <div class="mt-6">
                <h2 class="text-xl font-bold mb-4 font-mono flex items-center" style="color: {{ $primaryColor }}">
                    <span class="text-gray-500 mr-2">//</span> languages
                </h2>

                <div class="flex flex-wrap gap-3">
                    @foreach($languages as $language)
                        @php
                            $proficiency = match($language->proficiency) {
                                'native' => 'native',
                                'full_professional' => 'C2',
                                'professional' => 'C1',
                                'limited' => 'B1',
                                default => 'A1'
                            };
                        @endphp
                        <div class="px-4 py-2 rounded font-mono text-sm"
                             style="background-color: {{ $bgDark }}; border: 1px solid {{ $primaryColor }}40;">
                            <span style="color: {{ $primaryColor }}">{{ $language->name }}</span>
                            <span class="text-gray-500 text-xs ml-2">[{{ $proficiency }}]</span>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <!-- Footer Terminal -->
        <div class="mt-8 p-4 rounded-lg font-mono text-xs" style="background-color: {{ $bgDark }};">
            <p style="color: {{ $primaryColor }}">
                <span class="text-gray-500">$</span> echo "Thank you for reviewing my resume!"
            </p>
            <p class="text-green-500 animate-pulse">_</p>
        </div>
    </div>
</div>

<style>
    @media print {
        .bg-gray-900 {
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }
    }
</style>
