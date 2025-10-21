<div class="bg-white" style="font-family: 'Cairo', sans-serif; max-width: 210mm; min-height: 297mm; margin: 0 auto;">
    @php
        $primaryColor = '#8b5cf6';
        $secondaryColor = '#6366f1';
    @endphp

        <!-- Header with Gradient -->
    <div class="p-10 text-white relative overflow-hidden" style="background: linear-gradient(135deg, {{ $primaryColor }} 0%, {{ $secondaryColor }} 100%);">
        <div class="relative z-10">
            <h1 class="text-5xl font-bold mb-2">
                {{ $personalInfo->full_name }}
            </h1>
            @if($resume->job_title)
                <h2 class="text-2xl font-semibold opacity-90">
                    {{ $resume->job_title }}
                </h2>
            @endif
        </div>

        <!-- Decorative Circles -->
        <div class="absolute top-0 right-0 w-64 h-64 rounded-full opacity-10" style="background-color: white; transform: translate(30%, -30%);"></div>
        <div class="absolute bottom-0 left-0 w-48 h-48 rounded-full opacity-10" style="background-color: white; transform: translate(-30%, 30%);"></div>
    </div>

    <!-- Contact Bar -->
    <div class="px-10 py-4 flex flex-wrap justify-center gap-6 text-sm border-b-2" style="border-color: {{ $primaryColor }}20;">
        @if($personalInfo->email)
            <div class="flex items-center space-x-2 space-x-reverse">
                <div class="w-8 h-8 rounded-full flex items-center justify-center" style="background-color: {{ $primaryColor }}20;">
                    <svg class="w-4 h-4" style="color: {{ $primaryColor }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                </div>
                <span class="text-gray-700">{{ $personalInfo->email }}</span>
            </div>
        @endif

        @if($personalInfo->phone)
            <div class="flex items-center space-x-2 space-x-reverse">
                <div class="w-8 h-8 rounded-full flex items-center justify-center" style="background-color: {{ $primaryColor }}20;">
                    <svg class="w-4 h-4" style="color: {{ $primaryColor }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                    </svg>
                </div>
                <span class="text-gray-700">{{ $personalInfo->phone }}</span>
            </div>
        @endif

        @if($personalInfo->city || $personalInfo->country)
            <div class="flex items-center space-x-2 space-x-reverse">
                <div class="w-8 h-8 rounded-full flex items-center justify-center" style="background-color: {{ $primaryColor }}20;">
                    <svg class="w-4 h-4" style="color: {{ $primaryColor }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                    </svg>
                </div>
                <span class="text-gray-700">{{ implode('، ', array_filter([$personalInfo->city, $personalInfo->country])) }}</span>
            </div>
        @endif
    </div>

    <div class="px-10 py-8">
        <!-- Summary -->
        @if($resume->summary)
            <div class="mb-8 p-6 rounded-2xl" style="background: linear-gradient(135deg, {{ $primaryColor }}10 0%, {{ $secondaryColor }}10 100%);">
                <div class="flex items-center mb-3">
                    <div class="w-10 h-10 rounded-full flex items-center justify-center" style="background-color: {{ $primaryColor }};">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold mr-3" style="color: {{ $primaryColor }}">نبذة عني</h3>
                </div>
                <p class="text-gray-700 leading-relaxed">{{ $resume->summary }}</p>
            </div>
        @endif

        <!-- Experience -->
        @if($experiences && $experiences->count() > 0)
            <div class="mb-8">
                <div class="flex items-center mb-6">
                    <div class="w-10 h-10 rounded-full flex items-center justify-center" style="background-color: {{ $secondaryColor }};">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold mr-3" style="color: {{ $secondaryColor }}">الخبرات العملية</h3>
                </div>

                <div class="space-y-6">
                    @foreach($experiences as $index => $experience)
                        <div class="relative pl-8 border-l-4 pb-6" style="border-color: {{ $index % 2 == 0 ? $primaryColor : $secondaryColor }}20;">
                            <div class="absolute right-0 top-2 w-4 h-4 rounded-full transform translate-x-1/2"
                                 style="background: linear-gradient(135deg, {{ $primaryColor }} 0%, {{ $secondaryColor }} 100%);">
                            </div>

                            <div class="bg-white p-5 rounded-xl shadow-md hover:shadow-lg transition-shadow">
                                <div class="flex justify-between items-start mb-2">
                                    <div>
                                        <h4 class="text-lg font-bold" style="color: {{ $primaryColor }}">
                                            {{ $experience->job_title }}
                                        </h4>
                                        <p class="text-base font-semibold text-gray-700">
                                            {{ $experience->company }}
                                        </p>
                                    </div>
                                    <span class="px-3 py-1 rounded-full text-xs font-semibold text-white"
                                          style="background: linear-gradient(135deg, {{ $primaryColor }} 0%, {{ $secondaryColor }} 100%);">
                                        {{ \Carbon\Carbon::parse($experience->start_date)->format('Y/m') }} -
                                        {{ $experience->is_current ? 'حتى الآن' : \Carbon\Carbon::parse($experience->end_date)->format('Y/m') }}
                                    </span>
                                </div>

                                @if($experience->description)
                                    <p class="text-sm text-gray-600 mb-3">{{ $experience->description }}</p>
                                @endif

                                @if(isset($experience->achievements) && count($experience->achievements) > 0)
                                    <div class="space-y-2">
                                        @foreach($experience->achievements as $achievement)
                                            @if($achievement)
                                                <div class="flex items-start space-x-2 space-x-reverse">
                                                    <div class="w-2 h-2 rounded-full mt-2 flex-shrink-0" style="background-color: {{ $primaryColor }};"></div>
                                                    <p class="text-sm text-gray-700">{{ $achievement }}</p>
                                                </div>
                                            @endif
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <!-- Education & Skills Grid -->
        <div class="grid grid-cols-2 gap-8 mb-8">
            <!-- Education -->
            @if($educations && $educations->count() > 0)
                <div>
                    <div class="flex items-center mb-4">
                        <div class="w-10 h-10 rounded-full flex items-center justify-center" style="background-color: {{ $primaryColor }};">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold mr-3" style="color: {{ $primaryColor }}">التعليم</h3>
                    </div>

                    <div class="space-y-4">
                        @foreach($educations as $education)
                            <div class="p-4 rounded-xl" style="background-color: {{ $primaryColor }}10;">
                                <h4 class="text-base font-bold" style="color: {{ $primaryColor }}">
                                    {{ $education->degree }}
                                </h4>
                                <p class="text-sm font-semibold text-gray-700">{{ $education->field_of_study }}</p>
                                <p class="text-sm text-gray-600">{{ $education->institution }}</p>
                                <p class="text-xs text-gray-500 mt-1">
                                    {{ \Carbon\Carbon::parse($education->start_date)->format('Y') }} -
                                    {{ $education->is_current ? 'حتى الآن' : \Carbon\Carbon::parse($education->end_date)->format('Y') }}
                                </p>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- Skills -->
            @if($skills && $skills->count() > 0)
                <div>
                    <div class="flex items-center mb-4">
                        <div class="w-10 h-10 rounded-full flex items-center justify-center" style="background-color: {{ $secondaryColor }};">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold mr-3" style="color: {{ $secondaryColor }}">المهارات</h3>
                    </div>

                    <div class="flex flex-wrap gap-2">
                        @foreach($skills->take(12) as $skill)
                            <span class="px-4 py-2 rounded-full text-sm font-semibold text-white shadow-md"
                                  style="background: linear-gradient(135deg, {{ $primaryColor }} 0%, {{ $secondaryColor }} 100%);">
                                {{ $skill->name }}
                            </span>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        <!-- Languages & Certificates -->
        <div class="grid grid-cols-2 gap-8">
            @if($languages && $languages->count() > 0)
                <div>
                    <div class="flex items-center mb-4">
                        <div class="w-10 h-10 rounded-full flex items-center justify-center" style="background-color: {{ $primaryColor }};">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5h12M9 3v2m1.048 9.5A18.022 18.022 0 016.412 9m6.088 9h7M11 21l5-10 5 10M12.751 5C11.783 10.77 8.07 15.61 3 18.129"/>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold mr-3" style="color: {{ $primaryColor }}">اللغات</h3>
                    </div>

                    <div class="space-y-3">
                        @foreach($languages as $language)
                            @php
                                $levels = ['elementary' => 1, 'limited' => 2, 'professional' => 3, 'full_professional' => 4, 'native' => 5];
                                $level = $levels[$language->proficiency] ?? 3;
                            @endphp
                            <div class="p-3 rounded-lg" style="background-color: {{ $primaryColor }}10;">
                                <div class="flex justify-between items-center mb-2">
                                    <span class="font-semibold" style="color: {{ $primaryColor }}">{{ $language->name }}</span>
                                </div>
                                <div class="flex space-x-1 space-x-reverse">
                                    @for($i = 1; $i <= 5; $i++)
                                        <div class="flex-1 h-2 rounded-full {{ $i <= $level ? '' : 'opacity-20' }}"
                                             style="background: linear-gradient(135deg, {{ $primaryColor }} 0%, {{ $secondaryColor }} 100%);">
                                        </div>
                                    @endfor
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            @if($certificates && $certificates->count() > 0)
                <div>
                    <div class="flex items-center mb-4">
                        <div class="w-10 h-10 rounded-full flex items-center justify-center" style="background-color: {{ $secondaryColor }};">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold mr-3" style="color: {{ $secondaryColor }}">الشهادات</h3>
                    </div>

                    <div class="space-y-3">
                        @foreach($certificates->take(4) as $certificate)
                            <div class="p-3 rounded-lg" style="background-color: {{ $secondaryColor }}10;">
                                <p class="font-bold text-sm" style="color: {{ $secondaryColor }}">{{ $certificate->name }}</p>
                                <p class="text-xs text-gray-600">{{ $certificate->issuing_organization }}</p>
                                <p class="text-xs text-gray-500">{{ \Carbon\Carbon::parse($certificate->issue_date)->format('Y') }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
