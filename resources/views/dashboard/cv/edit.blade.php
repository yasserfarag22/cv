{{-- resources/views/dashboard/cv/edit.blade.php --}}
@extends('layouts.dashboard')

@section('title', 'تعديل السيرة الذاتية')

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">تعديل: {{ $cv->title }}</h1>
            <p class="page-subtitle">املأ جميع الأقسام لإنشاء سيرة ذاتية احترافية</p>
        </div>
        <div style="display: flex; gap: 10px;">
            <a href="{{ route('cv.preview', $cv->slug) }}" class="btn btn-secondary" target="_blank">
                <span>👁️</span>
                <span>معاينة</span>
            </a>
            <a href="{{ route('cv.export.pdf', $cv->slug) }}" class="btn btn-success">
                <span>📥</span>
                <span>تصدير PDF</span>
            </a>
        </div>
    </div>

    <!-- Progress Bar -->
    <div class="card">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
            <h3 style="font-size: 16px; font-weight: bold;">اكتمال السيرة الذاتية</h3>
            <span style="font-size: 18px; font-weight: bold; color: #667eea;">
            {{ $completionPercentage =
                ($cv->personalInfo ? 20 : 0) +
                ($cv->educations->count() > 0 ? 20 : 0) +
                ($cv->experiences->count() > 0 ? 30 : 0) +
                ($cv->skills->count() > 0 ? 20 : 0) +
                ($cv->certifications->count() > 0 ? 10 : 0)
            }}%
        </span>
        </div>
        <div style="width: 100%; height: 12px; background: #e2e8f0; border-radius: 6px; overflow: hidden;">
            <div style="width: {{ $completionPercentage }}%; height: 100%; background: linear-gradient(90deg, #667eea, #764ba2); transition: width 0.3s;"></div>
        </div>
    </div>

    <!-- Tabs Navigation -->
    <div class="card" style="padding: 0; overflow: hidden;">
        <div class="tabs-container" style="display: flex; overflow-x: auto; border-bottom: 2px solid #e2e8f0;">
            <button class="tab-btn active" data-tab="personal">
                <span>👤</span>
                <span>المعلومات الشخصية</span>
            </button>
            <button class="tab-btn" data-tab="experience">
                <span>💼</span>
                <span>الخبرات</span>
            </button>
            <button class="tab-btn" data-tab="education">
                <span>🎓</span>
                <span>التعليم</span>
            </button>
            <button class="tab-btn" data-tab="skills">
                <span>🛠️</span>
                <span>المهارات</span>
            </button>
            <button class="tab-btn" data-tab="certifications">
                <span>📜</span>
                <span>الشهادات</span>
            </button>
            <button class="tab-btn" data-tab="languages">
                <span>🌐</span>
                <span>اللغات</span>
            </button>
            <button class="tab-btn" data-tab="projects">
                <span>🚀</span>
                <span>المشاريع</span>
            </button>
            <button class="tab-btn" data-tab="references">
                <span>📞</span>
                <span>المراجع</span>
            </button>
            <button class="tab-btn" data-tab="ats">
                <span>⭐</span>
                <span>ATS تحسين</span>
            </button>
        </div>
    </div>

    <!-- Tab 1: Personal Info -->
    <div class="tab-content active" id="tab-personal">
        <div class="card">
            <h2 class="card-header">المعلومات الشخصية</h2>

            <form method="POST" action="{{ route('cv.personal-info.update', $cv->slug) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px;">
                    <div class="form-group">
                        <label class="form-label">الاسم الكامل *</label>
                        <input type="text" name="full_name" class="form-control"
                               value="{{ old('full_name', $cv->personalInfo->full_name ?? '') }}" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">المسمى الوظيفي</label>
                        <input type="text" name="job_title" class="form-control"
                               placeholder="مثال: مطور Full Stack"
                               value="{{ old('job_title', $cv->personalInfo->job_title ?? '') }}">
                    </div>

                    <div class="form-group">
                        <label class="form-label">البريد الإلكتروني *</label>
                        <input type="email" name="email" class="form-control"
                               value="{{ old('email', $cv->personalInfo->email ?? '') }}" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">رقم الهاتف</label>
                        <input type="tel" name="phone" class="form-control"
                               value="{{ old('phone', $cv->personalInfo->phone ?? '') }}">
                    </div>

                    <div class="form-group">
                        <label class="form-label">المدينة</label>
                        <input type="text" name="city" class="form-control"
                               value="{{ old('city', $cv->personalInfo->city ?? '') }}">
                    </div>

                    <div class="form-group">
                        <label class="form-label">الدولة</label>
                        <input type="text" name="country" class="form-control"
                               value="{{ old('country', $cv->personalInfo->country ?? '') }}">
                    </div>

                    <div class="form-group">
                        <label class="form-label">LinkedIn</label>
                        <input type="url" name="linkedin" class="form-control"
                               placeholder="https://linkedin.com/in/username"
                               value="{{ old('linkedin', $cv->personalInfo->linkedin ?? '') }}">
                    </div>

                    <div class="form-group">
                        <label class="form-label">GitHub</label>
                        <input type="url" name="github" class="form-control"
                               placeholder="https://github.com/username"
                               value="{{ old('github', $cv->personalInfo->github ?? '') }}">
                    </div>

                    <div class="form-group">
                        <label class="form-label">الموقع الشخصي</label>
                        <input type="url" name="website" class="form-control"
                               value="{{ old('website', $cv->personalInfo->website ?? '') }}">
                    </div>

                    <div class="form-group">
                        <label class="form-label">Portfolio</label>
                        <input type="url" name="portfolio" class="form-control"
                               value="{{ old('portfolio', $cv->personalInfo->portfolio ?? '') }}">
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">الملخص المهني</label>
                    <textarea name="professional_summary" class="form-control" rows="5"
                              placeholder="اكتب نبذة مختصرة عن خبراتك ومهاراتك...">{{ old('professional_summary', $cv->personalInfo->professional_summary ?? '') }}</textarea>
                    <small style="color: #718096; display: block; margin-top: 5px;">
                        💡 نصيحة: اكتب 3-4 جمل تلخص خبرتك وما تميزك عن الآخرين
                    </small>
                </div>

                <div class="form-group">
                    <label class="form-label">الصورة الشخصية</label>
                    <input type="file" name="profile_image" class="form-control" accept="image/*">
                    @if($cv->personalInfo && $cv->personalInfo->profile_image)
                        <div style="margin-top: 10px;">
                            <img src="{{ asset('storage/' . $cv->personalInfo->profile_image) }}"
                                 alt="Profile" style="width: 100px; height: 100px; border-radius: 50%; object-fit: cover;">
                        </div>
                    @endif
                </div>

                <button type="submit" class="btn btn-primary">
                    <span>💾</span>
                    <span>حفظ المعلومات الشخصية</span>
                </button>
            </form>
        </div>
    </div>

    <!-- Tab 2: Experience -->
    <div class="tab-content" id="tab-experience">
        <div class="card">
            <h2 class="card-header">الخبرات العملية</h2>

            <!-- Add Experience Button -->
            <button type="button" class="btn btn-primary" onclick="toggleForm('experience-form')" style="margin-bottom: 20px;">
                <span>➕</span>
                <span>إضافة خبرة عملية</span>
            </button>

            <!-- Add Experience Form (Hidden by default) -->
            <div id="experience-form" style="display: none; background: #f7fafc; padding: 20px; border-radius: 12px; margin-bottom: 20px;">
                <h3 style="margin-bottom: 15px; font-size: 18px;">إضافة خبرة جديدة</h3>
                <form method="POST" action="{{ route('cv.experience.store', $cv->slug) }}">
                    @csrf

                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 15px;">
                        <div class="form-group">
                            <label class="form-label">المسمى الوظيفي *</label>
                            <input type="text" name="job_title" class="form-control" required>
                        </div>

                        <div class="form-group">
                            <label class="form-label">اسم الشركة *</label>
                            <input type="text" name="company_name" class="form-control" required>
                        </div>

                        <div class="form-group">
                            <label class="form-label">الموقع</label>
                            <input type="text" name="location" class="form-control">
                        </div>

                        <div class="form-group">
                            <label class="form-label">نوع الوظيفة</label>
                            <select name="employment_type" class="form-control">
                                <option value="">اختر...</option>
                                <option value="full-time">دوام كامل</option>
                                <option value="part-time">دوام جزئي</option>
                                <option value="contract">عقد</option>
                                <option value="freelance">عمل حر</option>
                                <option value="internship">تدريب</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label class="form-label">تاريخ البدء *</label>
                            <input type="date" name="start_date" class="form-control" required>
                        </div>

                        <div class="form-group">
                            <label class="form-label">تاريخ الانتهاء</label>
                            <input type="date" name="end_date" class="form-control">
                        </div>
                    </div>

                    <div class="form-group">
                        <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
                            <input type="checkbox" name="is_current" value="1">
                            <span>أعمل حالياً في هذه الوظيفة</span>
                        </label>
                    </div>

                    <div class="form-group">
                        <label class="form-label">وصف الوظيفة</label>
                        <textarea name="description" class="form-control" rows="3"></textarea>
                    </div>

                    <div class="form-group">
                        <label class="form-label">الإنجازات والمهام (اختياري)</label>
                        <div id="achievements-container">
                            <input type="text" name="achievements[]" class="form-control" style="margin-bottom: 10px;" placeholder="إنجاز 1">
                        </div>
                        <button type="button" class="btn btn-secondary" onclick="addAchievement()">
                            ➕ إضافة إنجاز
                        </button>
                    </div>

                    <div style="display: flex; gap: 10px;">
                        <button type="submit" class="btn btn-success">حفظ</button>
                        <button type="button" class="btn btn-secondary" onclick="toggleForm('experience-form')">إلغاء</button>
                    </div>
                </form>
            </div>

            <!-- List of Experiences -->
            @if($cv->experiences->count() > 0)
                <div style="display: grid; gap: 15px;">
                    @foreach($cv->experiences as $exp)
                        <div style="background: white; border: 2px solid #e2e8f0; border-radius: 12px; padding: 20px;">
                            <div style="display: flex; justify-content: space-between; align-items: start;">
                                <div style="flex: 1;">
                                    <h3 style="font-size: 18px; font-weight: bold; margin-bottom: 5px;">{{ $exp->job_title }}</h3>
                                    <p style="color: #667eea; font-weight: 600; margin-bottom: 5px;">{{ $exp->company_name }}</p>
                                    <p style="color: #718096; font-size: 14px;">
                                        {{ $exp->duration }}
                                        @if($exp->location) • {{ $exp->location }} @endif
                                        @if($exp->employment_type) • {{ ucfirst($exp->employment_type) }} @endif
                                    </p>
                                    @if($exp->description)
                                        <p style="margin-top: 10px; color: #4a5568;">{{ $exp->description }}</p>
                                    @endif
                                    @if($exp->achievements)
                                        <ul style="margin-top: 10px; color: #4a5568;">
                                            @foreach($exp->achievements as $achievement)
                                                <li>{{ $achievement }}</li>
                                            @endforeach
                                        </ul>
                                    @endif
                                </div>
                                <div style="display: flex; gap: 8px;">
                                    <form method="POST" action="{{ route('cv.experience.destroy', [$cv->slug, $exp->id]) }}"
                                          onsubmit="return confirm('هل أنت متأكد؟')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger" style="padding: 8px 12px;">🗑️</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <p style="text-align: center; padding: 40px; color: #718096;">
                    لم تضف أي خبرات عملية بعد. ابدأ بإضافة أول خبرة!
                </p>
            @endif
        </div>
    </div>

    <!-- Tab 3: Education -->
    <div class="tab-content" id="tab-education">
        <div class="card">
            <h2 class="card-header">المؤهلات الدراسية</h2>

            <button type="button" class="btn btn-primary" onclick="toggleForm('education-form')" style="margin-bottom: 20px;">
                <span>➕</span>
                <span>إضافة مؤهل دراسي</span>
            </button>

            <div id="education-form" style="display: none; background: #f7fafc; padding: 20px; border-radius: 12px; margin-bottom: 20px;">
                <h3 style="margin-bottom: 15px; font-size: 18px;">إضافة مؤهل جديد</h3>
                <form method="POST" action="{{ route('cv.education.store', $cv->slug) }}">
                    @csrf

                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 15px;">
                        <div class="form-group">
                            <label class="form-label">الدرجة العلمية *</label>
                            <input type="text" name="degree" class="form-control" placeholder="بكالوريوس" required>
                        </div>

                        <div class="form-group">
                            <label class="form-label">التخصص *</label>
                            <input type="text" name="field_of_study" class="form-control" placeholder="علوم الحاسب" required>
                        </div>

                        <div class="form-group">
                            <label class="form-label">الجامعة/المؤسسة *</label>
                            <input type="text" name="institution" class="form-control" required>
                        </div>

                        <div class="form-group">
                            <label class="form-label">التقدير</label>
                            <input type="text" name="grade" class="form-control" placeholder="ممتاز">
                        </div>

                        <div class="form-group">
                            <label class="form-label">تاريخ البدء *</label>
                            <input type="date" name="start_date" class="form-control" required>
                        </div>

                        <div class="form-group">
                            <label class="form-label">تاريخ التخرج</label>
                            <input type="date" name="end_date" class="form-control">
                        </div>
                    </div>

                    <div class="form-group">
                        <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
                            <input type="checkbox" name="is_current" value="1">
                            <span>ما زلت أدرس</span>
                        </label>
                    </div>

                    <div class="form-group">
                        <label class="form-label">ملاحظات إضافية</label>
                        <textarea name="description" class="form-control" rows="2"></textarea>
                    </div>

                    <div style="display: flex; gap: 10px;">
                        <button type="submit" class="btn btn-success">حفظ</button>
                        <button type="button" class="btn btn-secondary" onclick="toggleForm('education-form')">إلغاء</button>
                    </div>
                </form>
            </div>

            @if($cv->educations->count() > 0)
                <div style="display: grid; gap: 15px;">
                    @foreach($cv->educations as $edu)
                        <div style="background: white; border: 2px solid #e2e8f0; border-radius: 12px; padding: 20px;">
                            <div style="display: flex; justify-content: space-between; align-items: start;">
                                <div>
                                    <h3 style="font-size: 18px; font-weight: bold; margin-bottom: 5px;">{{ $edu->degree }} في {{ $edu->field_of_study }}</h3>
                                    <p style="color: #667eea; font-weight: 600; margin-bottom: 5px;">{{ $edu->institution }}</p>
                                    <p style="color: #718096; font-size: 14px;">
                                        {{ $edu->duration }}
                                        @if($edu->grade) • التقدير: {{ $edu->grade }} @endif
                                    </p>
                                    @if($edu->description)
                                        <p style="margin-top: 10px; color: #4a5568;">{{ $edu->description }}</p>
                                    @endif
                                </div>
                                <form method="POST" action="{{ route('cv.education.destroy', [$cv->slug, $edu->id]) }}"
                                      onsubmit="return confirm('هل أنت متأكد؟')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger" style="padding: 8px 12px;">🗑️</button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <p style="text-align: center; padding: 40px; color: #718096;">
                    لم تضف أي مؤهلات دراسية بعد.
                </p>
            @endif
        </div>
    </div>


    <div class="tab-content" id="tab-skills">
        <div class="card">
            <h2 class="card-header">المهارات</h2>

            <button type="button" class="btn btn-primary" onclick="toggleForm('skill-form')" style="margin-bottom: 20px;">
                <span>➕</span>
                <span>إضافة مهارة</span>
            </button>

            <div id="skill-form" style="display: none; background: #f7fafc; padding: 20px; border-radius: 12px; margin-bottom: 20px;">
                <h3 style="margin-bottom: 15px; font-size: 18px;">إضافة مهارة جديدة</h3>
                <form method="POST" action="{{ route('cv.skill.store', $cv->slug) }}">
                    @csrf

                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 15px;">
                        <div class="form-group">
                            <label class="form-label">اسم المهارة *</label>
                            <input type="text" name="skill_name" class="form-control" placeholder="مثال: Laravel" required>
                        </div>

                        <div class="form-group">
                            <label class="form-label">التصنيف *</label>
                            <select name="category" class="form-control" required>
                                <option value="technical">تقنية</option>
                                <option value="soft">شخصية</option>
                                <option value="language">لغة برمجة</option>
                                <option value="other">أخرى</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label class="form-label">مستوى الإتقان *</label>
                            <select name="proficiency_level" class="form-control" required>
                                <option value="beginner">مبتدئ</option>
                                <option value="intermediate">متوسط</option>
                                <option value="advanced">متقدم</option>
                                <option value="expert">خبير</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label class="form-label">سنوات الخبرة</label>
                            <input type="number" name="years_of_experience" class="form-control" min="0" max="50">
                        </div>
                    </div>

                    <div style="display: flex; gap: 10px;">
                        <button type="submit" class="btn btn-success">حفظ</button>
                        <button type="button" class="btn btn-secondary" onclick="toggleForm('skill-form')">إلغاء</button>
                    </div>
                </form>
            </div>

            @if($cv->skills->count() > 0)
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 15px;">
                    @foreach($cv->skills->groupBy('category') as $category => $skills)
                        <div style="background: white; border: 2px solid #e2e8f0; border-radius: 12px; padding: 20px;">
                            <h3 style="font-size: 16px; font-weight: bold; margin-bottom: 15px; color: #667eea;">
                                {{ $category === 'technical' ? 'مهارات تقنية' : ($category === 'soft' ? 'مهارات شخصية' : 'مهارات أخرى') }}
                            </h3>
                            @foreach($skills as $skill)
                                <div style="display: flex; justify-content: space-between; align-items: center; padding: 10px; background: #f7fafc; border-radius: 8px; margin-bottom: 10px;">
                                    <div>
                                        <p style="font-weight: 600; margin-bottom: 3px;">{{ $skill->skill_name }}</p>
                                        <p style="font-size: 13px; color: #718096;">
                                            {{ ucfirst($skill->proficiency_level) }}
                                            @if($skill->years_of_experience) • {{ $skill->years_of_experience }} سنوات @endif
                                        </p>
                                    </div>
                                    <form method="POST" action="{{ route('cv.skill.destroy', [$cv->slug, $skill->id]) }}"
                                          onsubmit="return confirm('هل أنت متأكد؟')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger" style="padding: 6px 10px; font-size: 12px;">🗑️</button>
                                    </form>
                                </div>
                            @endforeach
                        </div>
                    @endforeach
                </div>
            @else
                <p style="text-align: center; padding: 40px; color: #718096;">
                    لم تضف أي مهارات بعد. ابدأ بإضافة مهاراتك!
                </p>
            @endif
        </div>
    </div>

    <!-- Tab 5: Certifications -->
    <div class="tab-content" id="tab-certifications">
        <div class="card">
            <h2 class="card-header">الشهادات والدورات</h2>

            <button type="button" class="btn btn-primary" onclick="toggleForm('certification-form')" style="margin-bottom: 20px;">
                <span>➕</span>
                <span>إضافة شهادة</span>
            </button>

            <div id="certification-form" style="display: none; background: #f7fafc; padding: 20px; border-radius: 12px; margin-bottom: 20px;">
                <h3 style="margin-bottom: 15px; font-size: 18px;">إضافة شهادة جديدة</h3>
                <form method="POST" action="{{ route('cv.certification.store', $cv->slug) }}">
                    @csrf

                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 15px;">
                        <div class="form-group">
                            <label class="form-label">اسم الشهادة *</label>
                            <input type="text" name="certification_name" class="form-control" required>
                        </div>

                        <div class="form-group">
                            <label class="form-label">الجهة المانحة *</label>
                            <input type="text" name="issuing_organization" class="form-control" required>
                        </div>

                        <div class="form-group">
                            <label class="form-label">تاريخ الإصدار *</label>
                            <input type="date" name="issue_date" class="form-control" required>
                        </div>

                        <div class="form-group">
                            <label class="form-label">تاريخ انتهاء الصلاحية</label>
                            <input type="date" name="expiry_date" class="form-control" id="expiry_date">
                        </div>

                        <div class="form-group">
                            <label class="form-label">رقم الشهادة</label>
                            <input type="text" name="credential_id" class="form-control">
                        </div>

                        <div class="form-group">
                            <label class="form-label">رابط التحقق</label>
                            <input type="url" name="credential_url" class="form-control">
                        </div>
                    </div>

                    <div class="form-group">
                        <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
                            <input type="checkbox" name="does_not_expire" value="1" onchange="document.getElementById('expiry_date').disabled = this.checked">
                            <span>لا تنتهي صلاحية هذه الشهادة</span>
                        </label>
                    </div>

                    <div style="display: flex; gap: 10px;">
                        <button type="submit" class="btn btn-success">حفظ</button>
                        <button type="button" class="btn btn-secondary" onclick="toggleForm('certification-form')">إلغاء</button>
                    </div>
                </form>
            </div>

            @if($cv->certifications->count() > 0)
                <div style="display: grid; gap: 15px;">
                    @foreach($cv->certifications as $cert)
                        <div style="background: white; border: 2px solid #e2e8f0; border-radius: 12px; padding: 20px;">
                            <div style="display: flex; justify-content: space-between; align-items: start;">
                                <div>
                                    <h3 style="font-size: 18px; font-weight: bold; margin-bottom: 5px;">{{ $cert->certification_name }}</h3>
                                    <p style="color: #667eea; font-weight: 600; margin-bottom: 5px;">{{ $cert->issuing_organization }}</p>
                                    <p style="color: #718096; font-size: 14px;">
                                        {{ $cert->issue_date->format('M Y') }}
                                        @if(!$cert->does_not_expire && $cert->expiry_date) - {{ $cert->expiry_date->format('M Y') }} @endif
                                    </p>
                                    @if($cert->credential_id)
                                        <p style="margin-top: 8px; font-size: 13px; color: #4a5568;">
                                            <strong>رقم الشهادة:</strong> {{ $cert->credential_id }}
                                        </p>
                                    @endif
                                    @if($cert->credential_url)
                                        <a href="{{ $cert->credential_url }}" target="_blank" style="color: #667eea; font-size: 13px; text-decoration: underline;">
                                            عرض الشهادة
                                        </a>
                                    @endif
                                </div>
                                <form method="POST" action="{{ route('cv.certification.destroy', [$cv->slug, $cert->id]) }}"
                                      onsubmit="return confirm('هل أنت متأكد؟')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger" style="padding: 8px 12px;">🗑️</button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <p style="text-align: center; padding: 40px; color: #718096;">
                    لم تضف أي شهادات بعد.
                </p>
            @endif
        </div>
    </div>

    <!-- Tab 6: Languages -->
    <div class="tab-content" id="tab-languages">
        <div class="card">
            <h2 class="card-header">اللغات</h2>

            <button type="button" class="btn btn-primary" onclick="toggleForm('language-form')" style="margin-bottom: 20px;">
                <span>➕</span>
                <span>إضافة لغة</span>
            </button>

            <div id="language-form" style="display: none; background: #f7fafc; padding: 20px; border-radius: 12px; margin-bottom: 20px;">
                <h3 style="margin-bottom: 15px; font-size: 18px;">إضافة لغة جديدة</h3>
                <form method="POST" action="{{ route('cv.language.store', $cv->slug) }}">
                    @csrf

                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 15px;">
                        <div class="form-group">
                            <label class="form-label">اللغة *</label>
                            <input type="text" name="language_name" class="form-control" placeholder="مثال: الإنجليزية" required>
                        </div>

                        <div class="form-group">
                            <label class="form-label">مستوى الإتقان *</label>
                            <select name="proficiency_level" class="form-control" required>
                                <option value="native">اللغة الأم</option>
                                <option value="fluent">طليق</option>
                                <option value="professional">احترافي</option>
                                <option value="intermediate">متوسط</option>
                                <option value="basic">أساسي</option>
                            </select>
                        </div>
                    </div>

                    <div style="display: flex; gap: 10px;">
                        <button type="submit" class="btn btn-success">حفظ</button>
                        <button type="button" class="btn btn-secondary" onclick="toggleForm('language-form')">إلغاء</button>
                    </div>
                </form>
            </div>

            @if($cv->languages->count() > 0)
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 15px;">
                    @foreach($cv->languages as $lang)
                        <div style="background: white; border: 2px solid #e2e8f0; border-radius: 12px; padding: 20px;">
                            <div style="display: flex; justify-content: space-between; align-items: center;">
                                <div>
                                    <h3 style="font-size: 18px; font-weight: bold; margin-bottom: 5px;">{{ $lang->language_name }}</h3>
                                    <p style="color: #667eea; font-weight: 600;">{{ ucfirst($lang->proficiency_level) }}</p>
                                </div>
                                <form method="POST" action="{{ route('cv.language.destroy', [$cv->slug, $lang->id]) }}"
                                      onsubmit="return confirm('هل أنت متأكد؟')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger" style="padding: 8px 12px;">🗑️</button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <p style="text-align: center; padding: 40px; color: #718096;">
                    لم تضف أي لغات بعد.
                </p>
            @endif
        </div>
    </div>

    <!-- Tab 7: Projects -->
    <div class="tab-content" id="tab-projects">
        <div class="card">
            <h2 class="card-header">المشاريع</h2>

            <button type="button" class="btn btn-primary" onclick="toggleForm('project-form')" style="margin-bottom: 20px;">
                <span>➕</span>
                <span>إضافة مشروع</span>
            </button>

            <div id="project-form" style="display: none; background: #f7fafc; padding: 20px; border-radius: 12px; margin-bottom: 20px;">
                <h3 style="margin-bottom: 15px; font-size: 18px;">إضافة مشروع جديد</h3>
                <form method="POST" action="{{ route('cv.project.store', $cv->slug) }}">
                    @csrf

                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 15px;">
                        <div class="form-group">
                            <label class="form-label">اسم المشروع *</label>
                            <input type="text" name="project_name" class="form-control" required>
                        </div>

                        <div class="form-group">
                            <label class="form-label">دورك في المشروع</label>
                            <input type="text" name="role" class="form-control" placeholder="مثال: Full Stack Developer">
                        </div>

                        <div class="form-group">
                            <label class="form-label">رابط المشروع</label>
                            <input type="url" name="project_url" class="form-control">
                        </div>

                        <div class="form-group">
                            <label class="form-label">رابط GitHub</label>
                            <input type="url" name="github_url" class="form-control">
                        </div>

                        <div class="form-group">
                            <label class="form-label">تاريخ البدء</label>
                            <input type="date" name="start_date" class="form-control">
                        </div>

                        <div class="form-group">
                            <label class="form-label">تاريخ الانتهاء</label>
                            <input type="date" name="end_date" class="form-control">
                        </div>
                    </div>

                    <div class="form-group">
                        <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
                            <input type="checkbox" name="is_ongoing" value="1">
                            <span>المشروع مستمر</span>
                        </label>
                    </div>

                    <div class="form-group">
                        <label class="form-label">وصف المشروع *</label>
                        <textarea name="description" class="form-control" rows="3" required></textarea>
                    </div>

                    <div class="form-group">
                        <label class="form-label">التقنيات المستخدمة</label>
                        <div id="tech-container">
                            <input type="text" name="technologies_used[]" class="form-control" style="margin-bottom: 10px;" placeholder="مثال: Laravel">
                        </div>
                        <button type="button" class="btn btn-secondary" onclick="addTechnology()">
                            ➕ إضافة تقنية
                        </button>
                    </div>

                    <div style="display: flex; gap: 10px;">
                        <button type="submit" class="btn btn-success">حفظ</button>
                        <button type="button" class="btn btn-secondary" onclick="toggleForm('project-form')">إلغاء</button>
                    </div>
                </form>
            </div>

            @if($cv->projects->count() > 0)
                <div style="display: grid; gap: 15px;">
                    @foreach($cv->projects as $project)
                        <div style="background: white; border: 2px solid #e2e8f0; border-radius: 12px; padding: 20px;">
                            <div style="display: flex; justify-content: space-between; align-items: start;">
                                <div style="flex: 1;">
                                    <h3 style="font-size: 18px; font-weight: bold; margin-bottom: 5px;">{{ $project->project_name }}</h3>
                                    @if($project->role)
                                        <p style="color: #667eea; font-weight: 600; margin-bottom: 5px;">{{ $project->role }}</p>
                                    @endif
                                    @if($project->duration)
                                        <p style="color: #718096; font-size: 14px; margin-bottom: 10px;">{{ $project->duration }}</p>
                                    @endif
                                    <p style="color: #4a5568; margin-bottom: 10px;">{{ $project->description }}</p>
                                    @if($project->technologies_used)
                                        <div style="display: flex; gap: 8px; flex-wrap: wrap; margin-bottom: 10px;">
                                            @foreach($project->technologies_used as $tech)
                                                <span style="background: #e2e8f0; color: #4a5568; padding: 4px 12px; border-radius: 12px; font-size: 12px;">
                                            {{ $tech }}
                                        </span>
                                            @endforeach
                                        </div>
                                    @endif
                                    @if($project->project_url || $project->github_url)
                                        <div style="display: flex; gap: 10px; font-size: 13px;">
                                            @if($project->project_url)
                                                <a href="{{ $project->project_url }}" target="_blank" style="color: #667eea;">🔗 عرض المشروع</a>
                                            @endif
                                            @if($project->github_url)
                                                <a href="{{ $project->github_url }}" target="_blank" style="color: #667eea;">💻 GitHub</a>
                                            @endif
                                        </div>
                                    @endif
                                </div>
                                <form method="POST" action="{{ route('cv.project.destroy', [$cv->slug, $project->id]) }}"
                                      onsubmit="return confirm('هل أنت متأكد؟')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger" style="padding: 8px 12px;">🗑️</button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <p style="text-align: center; padding: 40px; color: #718096;">
                    لم تضف أي مشاريع بعد.
                </p>
            @endif
        </div>
    </div>

    <!-- Tab 8: References -->
    <div class="tab-content" id="tab-references">
        <div class="card">
            <h2 class="card-header">المراجع</h2>

            <button type="button" class="btn btn-primary" onclick="toggleForm('reference-form')" style="margin-bottom: 20px;">
                <span>➕</span>
                <span>إضافة مرجع</span>
            </button>

            <div id="reference-form" style="display: none; background: #f7fafc; padding: 20px; border-radius: 12px; margin-bottom: 20px;">
                <h3 style="margin-bottom: 15px; font-size: 18px;">إضافة مرجع جديد</h3>
                <form method="POST" action="{{ route('cv.reference.store', $cv->slug) }}">
                    @csrf

                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 15px;">
                        <div class="form-group">
                            <label class="form-label">الاسم الكامل *</label>
                            <input type="text" name="full_name" class="form-control" required>
                        </div>

                        <div class="form-group">
                            <label class="form-label">المسمى الوظيفي *</label>
                            <input type="text" name="job_title" class="form-control" required>
                        </div>

                        <div class="form-group">
                            <label class="form-label">الشركة *</label>
                            <input type="text" name="company" class="form-control" required>
                        </div>

                        <div class="form-group">
                            <label class="form-label">العلاقة</label>
                            <input type="text" name="relationship" class="form-control" placeholder="مثال: المدير المباشر">
                        </div>

                        <div class="form-group">
                            <label class="form-label">البريد الإلكتروني</label>
                            <input type="email" name="email" class="form-control">
                        </div>

                        <div class="form-group">
                            <label class="form-label">رقم الهاتف</label>
                            <input type="tel" name="phone" class="form-control">
                        </div>
                    </div>

                    <div style="display: flex; gap: 10px;">
                        <button type="submit" class="btn btn-success">حفظ</button>
                        <button type="button" class="btn btn-secondary" onclick="toggleForm('reference-form')">إلغاء</button>
                    </div>
                </form>
            </div>

            @if($cv->references->count() > 0)
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 15px;">
                    @foreach($cv->references as $ref)
                        <div style="background: white; border: 2px solid #e2e8f0; border-radius: 12px; padding: 20px;">
                            <div style="display: flex; justify-content: space-between; align-items: start;">
                                <div>
                                    <h3 style="font-size: 18px; font-weight: bold; margin-bottom: 5px;">{{ $ref->full_name }}</h3>
                                    <p style="color: #667eea; font-weight: 600; margin-bottom: 3px;">{{ $ref->job_title }}</p>
                                    <p style="color: #718096; font-size: 14px; margin-bottom: 8px;">{{ $ref->company }}</p>
                                    @if($ref->relationship)
                                        <p style="color: #4a5568; font-size: 13px; margin-bottom: 8px;">
                                            <strong>العلاقة:</strong> {{ $ref->relationship }}
                                        </p>
                                    @endif
                                    @if($ref->email || $ref->phone)
                                        <p style="color: #4a5568; font-size: 13px;">
                                            @if($ref->email){{ $ref->email }}@endif
                                            @if($ref->email && $ref->phone) • @endif
                                            @if($ref->phone){{ $ref->phone }}@endif
                                        </p>
                                    @endif
                                </div>
                                <form method="POST" action="{{ route('cv.reference.destroy', [$cv->slug, $ref->id]) }}"
                                      onsubmit="return confirm('هل أنت متأكد؟')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger" style="padding: 8px 12px;">🗑️</button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <p style="text-align: center; padding: 40px; color: #718096;">
                    لم تضف أي مراجع بعد. (اختياري)
                </p>
            @endif
        </div>
    </div>
    <!-- Tab 9: ATS Optimization -->
    <div class="tab-content" id="tab-ats">
        <div class="card">
            <h2 class="card-header">تحسين السيرة الذاتية لنظام ATS</h2>

            @include('dashboard.cv.ats-dashboard')
        </div>
    </div>

    <style>
        .tabs-container {
            background: white;
        }

        .tab-btn {
            padding: 15px 20px;
            background: none;
            border: none;
            border-bottom: 3px solid transparent;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            white-space: nowrap;
            color: #718096;
            font-weight: 600;
            transition: all 0.3s;
        }

        .tab-btn:hover {
            color: #667eea;
            background: #f7fafc;
        }

        .tab-btn.active {
            color: #667eea;
            border-bottom-color: #667eea;
        }

        .tab-content {
            display: none;
        }

        .tab-content.active {
            display: block;
        }
    </style>

    @push('scripts')
        <script>
            // Tab Switching
            document.querySelectorAll('.tab-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    const tabId = this.dataset.tab;

                    // Remove active class from all tabs and contents
                    document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
                    document.querySelectorAll('.tab-content').forEach(c => c.classList.remove('active'));

                    // Add active class to clicked tab and corresponding content
                    this.classList.add('active');
                    document.getElementById('tab-' + tabId).classList.add('active');
                });
            });

            // Toggle Forms
            function toggleForm(formId) {
                const form = document.getElementById(formId);
                form.style.display = form.style.display === 'none' ? 'block' : 'none';
            }

            // Add Achievement Field
            function addAchievement() {
                const container = document.getElementById('achievements-container');
                const input = document.createElement('input');
                input.type = 'text';
                input.name = 'achievements[]';
                input.className = 'form-control';
                input.style.marginBottom = '10px';
                input.placeholder = 'إنجاز ' + (container.children.length + 1);
                container.appendChild(input);
            }
        </script>
        <script>
            function addTechnology() {
                const container = document.getElementById('tech-container');
                const input = document.createElement('input');
                input.type = 'text';
                input.name = 'technologies_used[]';
                input.className = 'form-control';
                input.style.marginBottom = '10px';
                input.placeholder = 'تقنية ' + (container.children.length + 1);
                container.appendChild(input);
            }
        </script>
    @endpush
@endsection
