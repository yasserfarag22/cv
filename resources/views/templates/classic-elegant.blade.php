<div class="bg-white" style="font-family: 'Cairo', sans-serif; max-width: 210mm; min-height: 297mm; margin: 0 auto;">
    @php
        $primaryColor = '#1f2937';
        $secondaryColor = '#6b7280';
    @endphp

    <div class="flex">
        <!-- Left Sidebar -->
        <div class="w-1/3 p-8" style="background-color: #f9fafb;">
            <!-- Photo Placeholder -->
            <div class="w-32 h-32 mx-auto mb-6 rounded-full bg-gray-300 flex items-center justify-center">
                <svg class="w-16 h-16 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
            </div>

            <!-- Contact Info -->
            <div class="mb-6">
                <h3 class="text-sm font-bold mb-3 uppercase tracking-wide" style="color: {{ $primaryColor }}">
                    معلومات التواصل
                </h3>
                <div class="space-y-2 text-xs">
                    @if($personalInfo->email)
                        <div class="flex items-start space-x-2 space-x-reverse">
                            <svg class="w-4 h-4 flex-shrink-0 mt-0.5" style="color: {{ $secondaryColor }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                            <span class="break-all">{{ $personalInfo->email }}</span>
                        </div>
                    @endif
                    @if($personalInfo->phone)
                        <div class="flex items-start space-x-2 space-x-reverse">
                            <svg class="w-4 h-4 flex-shrink-0 mt-0.5" style="color: {{ $secondaryColor }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                            </svg>
                            <span>{{ $personalInfo->phone }}</span>
                        </div>
                    @endif
                    @if($personalInfo->city || $personalInfo->country)
                        <div class="flex items-start space-x-2 space-x-reverse">
                            <svg class="w-4 h-4 flex-shrink-0 mt-0.5" style="color: {{ $secondaryColor }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                            </svg>
                            <span>{{ implode('، ', array_filter([$personalInfo->city, $personalInfo->country])) }}</span>
                        </div>
                    @endif
                    @if($personalInfo->linkedin_url)
                        <div class="flex items-start space-x-2 space-x-reverse">
                            <svg class="w-4 h-4 flex-shrink-0 mt-0.5" style="color: {{ $secondaryColor }}" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/>
                            </svg>
                            <span class="text-xs">LinkedIn</span>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Skills -->
            @if($skills && $skills->count() > 0)
                <div class="mb-6">
                    <h3 class="text-sm font-bold mb-3 uppercase tracking-wide" style="color: {{ $primaryColor }}">
                        المهارات
                    </h3>
                    <div class="space-y-3">
                        @foreach($skills->take(8) as $skill)
                            <div>
                                <div class="flex justify-between mb-1">
                                    <span class="text-xs font-semibold">{{ $skill->name }}</span>
                                    <span class="text-xs text-gray-500">{{ $skill->percentage ?? 80 }}%</span>
                                </div>
                                <div class="w-full bg-gray-300 rounded-full h-1.5">
                                    <div class="h-1.5 rounded-full"
                                         style="background-color: {{ $primaryColor }}; width: {{ $skill->percentage ?? 80 }}%">
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- Languages -->
            @if($languages && $languages->count() > 0)
                <div class="mb-6">
                    <h3 class="text-sm font-bold mb-3 uppercase tracking-wide" style="color: {{ $primaryColor }}">
                        اللغات
                    </h3>
                    <div class="space-y-2">
                        @foreach($languages as $language)
                            @php
                                $levels = [
                                    'elementary' => 1,
                                    'limited' => 2,
                                    'professional' => 3,
                                    'full_professional' => 4,
                                    'native' => 5
                                ];
                                $level = $levels[$language->proficiency] ?? 3;
                            @endphp
                            <div>
                                <p class="text-xs font-semibold mb-1">{{ $language->name }}</p>
                                <div class="flex space-x-1 space-x-reverse">
                                    @for($i = 1; $i <= 5; $i++)
                                        <div class="w-6 h-1.5 rounded {{ $i <= $level ? '' : 'opacity-30' }}"
                                             style="background-color: {{ $primaryColor }}">
                                        </div>
                                    @endfor
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- Certificates -->
            @if($certificates && $certificates->count() > 0)
                <div>
                    <h3 class="text-sm font-bold mb-3 uppercase tracking-wide" style="color: {{ $primaryColor }}">
                        الشهادات
                    </h3>
                    <div class="space-y-3">
                        @foreach($certificates->take(3) as $certificate)
                            <div class="text-xs">
                                <p class="font-bold">{{ $certificate->name }}</p>
                                <p class="text-gray-600">{{ $certificate->issuing_organization }}</p>
                                <p class="text-gray-500">{{ \Carbon\Carbon::parse($certificate->issue_date)->format('Y') }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        <!-- Right Content -->
        <div class="w-2/3 p-8">
            <!-- Name & Title -->
            <div class="mb-8">
                <h1 class="text-4xl font-bold mb-2" style="color: {{ $primaryColor }}">
                    {{ $personalInfo->full_name }}
                </h1>
                @if($resume->job_title)
                    <h2 class="text-xl font-semibold" style="color: {{ $secondaryColor }}">
                        {{ $resume->job_title }}
                    </h2>
                @endif
                <div class="w-20 h-1 mt-3" style="background-color: {{ $primaryColor }}"></div>
            </div>

            <!-- Summary -->
            @if($resume->summary)
                <div class="mb-6">
                    <h3 class="text-base font-bold mb-2 uppercase tracking-wide" style="color: {{ $primaryColor }}">
                        الملف الشخصي
                    </h3>
                    <p class="text-sm text-gray-700 leading-relaxed">{{ $resume->summary }}</p>
                </div>
            @endif

            <!-- Experience -->
            @if($experiences && $experiences->count() > 0)
                <div class="mb-6">
                    <h3 class="text-base font-bold mb-4 uppercase tracking-wide" style="color: {{ $primaryColor }}">
                        الخبرات العملية
                    </h3>
                    @foreach($experiences as $experience)
                        <div class="mb-5 relative pl-6 border-l-2 border-gray-300">
                            <div class="absolute right-0 top-1 w-3 h-3 rounded-full transform translate-x-1/2"
                                 style="background-color: {{ $primaryColor }}"></div>

                            <div class="flex justify-between items-start mb-1">
                                <div>
                                    <h4 class="text-base font-bold" style="color: {{ $primaryColor }}">
                                        {{ $experience->job_title }}
                                    </h4>
                                    <p class="text-sm font-semibold" style="color: {{ $secondaryColor }}">
                                        {{ $experience->company }}
                                    </p>
                                </div>
                                <span class="text-xs text-gray-600">
                                    {{ \Carbon\Carbon::parse($experience->start_date)->format('Y/m') }} -
                                    {{ $experience->is_current ? 'حتى الآن' : \Carbon\Carbon::parse($experience->end_date)->format('Y/m') }}
                                </span>
                            </div>

                            @if($experience->description)
                                <p class="text-xs text-gray-700 mb-2">{{ $experience->description }}</p>
                            @endif

                            @if(isset($experience->achievements) && count($experience->achievements) > 0)
                                <ul class="list-disc list-inside text-xs text-gray-700 space-y-1">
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
                <div>
                    <h3 class="text-base font-bold mb-4 uppercase tracking-wide" style="color: {{ $primaryColor }}">
                        التعليم
                    </h3>
                    @foreach($educations as $education)
                        <div class="mb-4 relative pl-6 border-l-2 border-gray-300">
                            <div class="absolute right-0 top-1 w-3 h-3 rounded-full transform translate-x-1/2"
                                 style="background-color: {{ $primaryColor }}"></div>

                            <div class="flex justify-between items-start">
                                <div>
                                    <h4 class="text-base font-bold" style="color: {{ $primaryColor }}">
                                        {{ $education->degree }}
                                    </h4>
                                    <p class="text-sm">{{ $education->field_of_study }}</p>
                                    <p class="text-sm font-semibold" style="color: {{ $secondaryColor }}">
                                        {{ $education->institution }}
                                    </p>
                                </div>
                                <span class="text-xs text-gray-600">
                                    {{ \Carbon\Carbon::parse($education->start_date)->format('Y') }} -
                                    {{ $education->is_current ? 'حتى الآن' : \Carbon\Carbon::parse($education->end_date)->format('Y') }}
                                </span>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>
