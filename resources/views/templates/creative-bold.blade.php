<div class="bg-white" style="font-family: 'Cairo', sans-serif; max-width: 210mm; min-height: 297mm; margin: 0 auto;">
    @php
        $primaryColor = '#ef4444';
        $secondaryColor = '#dc2626';
        $accentColor = '#fca5a5';
    @endphp

    <div class="flex">
        <!-- Right Colored Sidebar -->
        <div class="w-2/5 text-white p-8 relative overflow-hidden" style="background: linear-gradient(180deg, {{ $primaryColor }} 0%, {{ $secondaryColor }} 100%);">
            <!-- Geometric Shapes -->
            <div class="absolute top-0 left-0 w-32 h-32 opacity-20" style="background-color: white; transform: rotate(45deg) translate(-50%, -50%);"></div>
            <div class="absolute bottom-0 right-0 w-40 h-40 rounded-full opacity-10" style="background-color: white;"></div>

            <div class="relative z-10">
                <!-- Photo Circle -->
                <div class="w-40 h-40 mx-auto mb-6 rounded-full bg-white shadow-2xl flex items-center justify-center">
                    <svg class="w-20 h-20 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                </div>

                <!-- Name -->
                <h1 class="text-3xl font-black text-center mb-2">
                    {{ $personalInfo->full_name }}
                </h1>
                @if($resume->job_title)
                    <p class="text-center text-lg font-bold opacity-90 mb-6">
                        {{ $resume->job_title }}
                    </p>
                @endif

                <div class="w-20 h-1 bg-white mx-auto mb-8"></div>

                <!-- Contact -->
                <div class="mb-8">
                    <h3 class="text-sm font-black uppercase tracking-wider mb-4 flex items-center">
                        <div class="w-8 h-0.5 bg-white ml-2"></div>
                        تواصل معي
                    </h3>
                    <div class="space-y-3 text-sm">
                        @if($personalInfo->email)
                            <div class="flex items-start space-x-2 space-x-reverse">
                                <svg class="w-5 h-5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"/>
                                    <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"/>
                                </svg>
                                <span class="break-all">{{ $personalInfo->email }}</span>
                            </div>
                        @endif
                        @if($personalInfo->phone)
                            <div class="flex items-start space-x-2 space-x-reverse">
                                <svg class="w-5 h-5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z"/>
                                </svg>
                                <span>{{ $personalInfo->phone }}</span>
                            </div>
                        @endif
                        @if($personalInfo->city || $personalInfo->country)
                            <div class="flex items-start space-x-2 space-x-reverse">
                                <svg class="w-5 h-5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"/>
                                </svg>
                                <span>{{ implode('، ', array_filter([$personalInfo->city, $personalInfo->country])) }}</span>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Skills -->
                @if($skills && $skills->count() > 0)
                    <div class="mb-8">
                        <h3 class="text-sm font-black uppercase tracking-wider mb-4 flex items-center">
                            <div class="w-8 h-0.5 bg-white ml-2"></div>
                            المهارات
                        </h3>
                        <div class="space-y-3">
                            @foreach($skills->take(8) as $skill)
                                <div>
                                    <div class="flex justify-between text-xs font-bold mb-1">
                                        <span>{{ $skill->name }}</span>
                                        <span>{{ $skill->percentage ?? 80 }}%</span>
                                    </div>
                                    <div class="w-full bg-white bg-opacity-30 rounded-full h-2">
                                        <div class="bg-white h-2 rounded-full shadow" style="width: {{ $skill->percentage ?? 80 }}%"></div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- Languages -->
                @if($languages && $languages->count() > 0)
                    <div>
                        <h3 class="text-sm font-black uppercase tracking-wider mb-4 flex items-center">
                            <div class="w-8 h-0.5 bg-white ml-2"></div>
                            اللغات
                        </h3>
                        <div class="space-y-2 text-sm">
                            @foreach($languages as $language)
                                <div class="flex justify-between items-center">
                                    <span class="font-bold">{{ $language->name }}</span>
                                    <div class="flex space-x-1 space-x-reverse">
                                        @php
                                            $levels = ['elementary' => 1, 'limited' => 2, 'professional' => 3, 'full_professional' => 4, 'native' => 5];
                                            $level = $levels[$language->proficiency] ?? 3;
                                        @endphp
                                        @for($i = 1; $i <= 5; $i++)
                                            <div class="w-3 h-3 rounded-full {{ $i <= $level ? 'bg-white' : 'bg-white bg-opacity-30' }}"></div>
                                        @endfor
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </div>

        <!-- Left Content -->
        <div class="w-3/5 p-8">
            <!-- Summary -->
            @if($resume->summary)
                <div class="mb-8">
                    <h2 class="text-3xl font-black mb-4 relative inline-block" style="color: {{ $primaryColor }}">
                        من أنا؟
                        <div class="absolute bottom-0 left-0 w-full h-2" style="background-color: {{ $accentColor }}; transform: translateY(4px);"></div>
                    </h2>
                    <p class="text-gray-700 leading-relaxed text-justify">{{ $resume->summary }}</p>
                </div>
            @endif

            <!-- Experience -->
            @if($experiences && $experiences->count() > 0)
                <div class="mb-8">
                    <h2 class="text-3xl font-black mb-6 relative inline-block" style="color: {{ $primaryColor }}">
                        خبراتي
                        <div class="absolute bottom-0 left-0 w-full h-2" style="background-color: {{ $accentColor }}; transform: translateY(4px);"></div>
                    </h2>

                    @foreach($experiences as $experience)
                        <div class="mb-6 relative">
                            <div class="absolute right-0 top-0 w-1 h-full" style="background-color: {{ $accentColor }};"></div>
                            <div class="pr-6">
                                <div class="flex justify-between items-start mb-2">
                                    <div>
                                        <h3 class="text-xl font-black" style="color: {{ $primaryColor }}">
                                            {{ $experience->job_title }}
                                        </h3>
                                        <p class="text-base font-bold text-gray-700">{{ $experience->company }}</p>
                                    </div>
                                    <span class="px-3 py-1 text-xs font-bold text-white rounded" style="background-color: {{ $secondaryColor }};">
                                        {{ \Carbon\Carbon::parse($experience->start_date)->format('Y') }} -
                                        {{ $experience->is_current ? 'الآن' : \Carbon\Carbon::parse($experience->end_date)->format('Y') }}
                                    </span>
                                </div>

                                @if($experience->description)
                                    <p class="text-sm text-gray-600 mb-2">{{ $experience->description }}</p>
                                @endif

                                @if(isset($experience->achievements) && count($experience->achievements) > 0)
                                    <ul class="space-y-1">
                                        @foreach($experience->achievements as $achievement)
                                            @if($achievement)
                                                <li class="text-sm text-gray-700 flex items-start">
                                                    <span class="w-2 h-2 rounded-full mt-1.5 ml-2 flex-shrink-0" style="background-color: {{ $primaryColor }};"></span>
                                                    <span>{{ $achievement }}</span>
                                                </li>
                                            @endif
                                        @endforeach
                                    </ul>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif

            <!-- Education -->
            @if($educations && $educations->count() > 0)
                <div class="mb-8">
                    <h2 class="text-3xl font-black mb-6 relative inline-block" style="color: {{ $primaryColor }}">
                        تعليمي
                        <div class="absolute bottom-0 left-0 w-full h-2" style="background-color: {{ $accentColor }}; transform: translateY(4px);"></div>
                    </h2>

                    @foreach($educations as $education)
                        <div class="mb-5 p-4 rounded-lg" style="background-color: {{ $accentColor }}20;">
                            <div class="flex justify-between items-start">
                                <div>
                                    <h3 class="text-lg font-black" style="color: {{ $primaryColor }}">
                                        {{ $education->degree }}
                                    </h3>
                                    <p class="text-base font-bold text-gray-700">{{ $education->field_of_study }}</p>
                                    <p class="text-sm font-semibold text-gray-600">{{ $education->institution }}</p>
                                </div>
                                <span class="text-sm font-bold text-gray-600">
                                    {{ \Carbon\Carbon::parse($education->start_date)->format('Y') }} -
                                    {{ $education->is_current ? 'الآن' : \Carbon\Carbon::parse($education->end_date)->format('Y') }}
                                </span>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif

            <!-- Certificates -->
            @if($certificates && $certificates->count() > 0)
                <div>
                    <h2 class="text-3xl font-black mb-6 relative inline-block" style="color: {{ $primaryColor }}">
                        شهاداتي
                        <div class="absolute bottom-0 left-0 w-full h-2" style="background-color: {{ $accentColor }}; transform: translateY(4px);"></div>
                    </h2>

                    <div class="grid grid-cols-2 gap-4">
                        @foreach($certificates as $certificate)
                            <div class="p-4 rounded-lg border-2" style="border-color: {{ $accentColor }};">
                                <h4 class="text-sm font-black mb-1" style="color: {{ $primaryColor }}">
                                    {{ $certificate->name }}
                                </h4>
                                <p class="text-xs font-bold text-gray-600">{{ $certificate->issuing_organization }}</p>
                                <p class="text-xs text-gray-500">{{ \Carbon\Carbon::parse($certificate->issue_date)->format('Y') }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
