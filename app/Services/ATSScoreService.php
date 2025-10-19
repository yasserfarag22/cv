<?php

// app/Services/ATSScoreService.php

namespace App\Services;

use App\Models\CV;

class ATSScoreService
{
    private $cv;
    private $score = 0;
    private $suggestions = [];
    private $maxScore = 100;

    public function __construct(CV $cv)
    {
        $this->cv = $cv;
    }

    public function calculateScore(): array
    {
        $this->checkPersonalInfo();
        $this->checkWorkExperience();
        $this->checkEducation();
        $this->checkSkills();
        $this->checkFormatting();
        $this->checkKeywords();
        $this->checkCompleteness();

        return [
            'score' => round($this->score),
            'maxScore' => $this->maxScore,
            'percentage' => round(($this->score / $this->maxScore) * 100),
            'suggestions' => $this->suggestions,
            'rating' => $this->getRating()
        ];
    }

    private function checkPersonalInfo()
    {
        $info = $this->cv->personalInfo;
        if (!$info) {
            $this->suggestions[] = 'أضف معلوماتك الشخصية الأساسية';
            return;
        }

        // Name (5 points)
        if ($info->full_name) {
            $this->score += 5;
        } else {
            $this->suggestions[] = 'أضف اسمك الكامل';
        }

        // Email (5 points)
        if ($info->email) {
            $this->score += 5;
        } else {
            $this->suggestions[] = 'أضف بريدك الإلكتروني';
        }

        // Phone (5 points)
        if ($info->phone) {
            $this->score += 5;
        } else {
            $this->suggestions[] = 'أضف رقم هاتفك';
        }

        // Location (3 points)
        if ($info->city && $info->country) {
            $this->score += 3;
        } else {
            $this->suggestions[] = 'أضف موقعك الجغرافي (المدينة والدولة)';
        }

        // Professional Summary (7 points)
        if ($info->professional_summary) {
            $wordCount = str_word_count($info->professional_summary);
            if ($wordCount >= 30 && $wordCount <= 150) {
                $this->score += 7;
            } else if ($wordCount < 30) {
                $this->score += 3;
                $this->suggestions[] = 'اجعل الملخص المهني أطول (على الأقل 30 كلمة)';
            } else {
                $this->score += 5;
                $this->suggestions[] = 'اختصر الملخص المهني (لا يزيد عن 150 كلمة)';
            }
        } else {
            $this->suggestions[] = 'أضف ملخصاً مهنياً يبرز خبراتك';
        }

        // LinkedIn (2 points)
        if ($info->linkedin) {
            $this->score += 2;
        }
    }

    private function checkWorkExperience()
    {
        $experiences = $this->cv->experiences;

        if ($experiences->count() === 0) {
            $this->suggestions[] = 'أضف خبراتك العملية (مهم جداً!)';
            return;
        }

        // Has experience (10 points)
        $this->score += 10;

        // Multiple experiences (5 points)
        if ($experiences->count() >= 2) {
            $this->score += 5;
        } else {
            $this->suggestions[] = 'أضف المزيد من الخبرات العملية إن وجدت';
        }

        // Check each experience quality
        $totalQuality = 0;
        foreach ($experiences as $exp) {
            $quality = 0;

            // Has description (3 points)
            if ($exp->description && strlen($exp->description) > 50) {
                $quality += 3;
            }

            // Has achievements (5 points)
            if ($exp->achievements && count($exp->achievements) > 0) {
                $quality += 5;
            } else {
                $this->suggestions[] = "أضف إنجازات محددة في وظيفة {$exp->job_title}";
            }

            // Has location (1 point)
            if ($exp->location) {
                $quality += 1;
            }

            // Has employment type (1 point)
            if ($exp->employment_type) {
                $quality += 1;
            }

            $totalQuality += $quality;
        }

        // Average quality score (max 10 points)
        $avgQuality = $totalQuality / $experiences->count();
        $this->score += min(10, $avgQuality);

        // Check for action verbs
        $hasActionVerbs = false;
        foreach ($experiences as $exp) {
            if ($this->containsActionVerbs($exp->description)) {
                $hasActionVerbs = true;
                break;
            }
        }

        if ($hasActionVerbs) {
            $this->score += 3;
        } else {
            $this->suggestions[] = 'استخدم أفعال إنجاز قوية في وصف خبراتك (مثل: أدرت، طورت، حققت)';
        }
    }

    private function checkEducation()
    {
        $educations = $this->cv->educations;

        if ($educations->count() === 0) {
            $this->suggestions[] = 'أضف مؤهلاتك الدراسية';
            return;
        }

        // Has education (8 points)
        $this->score += 8;

        // Check quality
        foreach ($educations as $edu) {
            // Has grade (2 points)
            if ($edu->grade) {
                $this->score += 2;
                break;
            }
        }
    }

    private function checkSkills()
    {
        $skills = $this->cv->skills;

        if ($skills->count() === 0) {
            $this->suggestions[] = 'أضف مهاراتك (مهم جداً لأنظمة ATS!)';
            return;
        }

        // Has skills (8 points)
        $this->score += 8;

        // Sufficient number of skills (5 points)
        if ($skills->count() >= 5 && $skills->count() <= 15) {
            $this->score += 5;
        } else if ($skills->count() < 5) {
            $this->suggestions[] = 'أضف المزيد من المهارات (يفضل 5-15 مهارة)';
        } else {
            $this->suggestions[] = 'عدد المهارات كثير جداً، ركز على الأهم';
        }

        // Has proficiency levels (2 points)
        $hasProficiency = $skills->where('proficiency_level', '!=', null)->count() > 0;
        if ($hasProficiency) {
            $this->score += 2;
        }

        // Mix of technical and soft skills (3 points)
        $hasTechnical = $skills->where('category', 'technical')->count() > 0;
        $hasSoft = $skills->where('category', 'soft')->count() > 0;
        if ($hasTechnical && $hasSoft) {
            $this->score += 3;
        }
    }

    private function checkFormatting()
    {
        // Using ATS-friendly template (10 points)
        if ($this->cv->is_ats_friendly) {
            $this->score += 10;
        } else {
            $this->suggestions[] = 'استخدم قالب ATS-Friendly لزيادة فرص قبول سيرتك الذاتية';
        }

        // No special characters in name
        if ($this->cv->personalInfo) {
            $name = $this->cv->personalInfo->full_name;
            if (preg_match('/^[a-zA-Z\s\u0600-\u06FF]+$/', $name)) {
                $this->score += 2;
            }
        }
    }

    private function checkKeywords()
    {
        // Check for relevant keywords in experience descriptions
        $commonKeywords = [
            'managed', 'developed', 'created', 'improved', 'achieved', 'implemented',
            'led', 'designed', 'analyzed', 'coordinated', 'increased', 'reduced'
        ];

        $hasKeywords = false;
        foreach ($this->cv->experiences as $exp) {
            $description = strtolower($exp->description ?? '');
            foreach ($commonKeywords as $keyword) {
                if (strpos($description, $keyword) !== false) {
                    $hasKeywords = true;
                    break 2;
                }
            }
        }

        if ($hasKeywords) {
            $this->score += 5;
        } else {
            $this->suggestions[] = 'استخدم كلمات مفتاحية قوية في وصف خبراتك';
        }
    }

    private function checkCompleteness()
    {
        // Has certifications (3 points bonus)
        if ($this->cv->certifications->count() > 0) {
            $this->score += 3;
        }

        // Has languages (2 points bonus)
        if ($this->cv->languages->count() > 0) {
            $this->score += 2;
        }

        // Has projects (3 points bonus)
        if ($this->cv->projects->count() > 0) {
            $this->score += 3;
        }
    }

    private function containsActionVerbs($text)
    {
        if (!$text) return false;

        $actionVerbs = [
            'أدرت', 'طورت', 'أنشأت', 'حسنت', 'حققت', 'نفذت',
            'قدت', 'صممت', 'حللت', 'نسقت', 'زدت', 'قللت',
            'managed', 'developed', 'created', 'improved', 'achieved',
            'implemented', 'led', 'designed', 'analyzed'
        ];

        $text = strtolower($text);
        foreach ($actionVerbs as $verb) {
            if (strpos($text, strtolower($verb)) !== false) {
                return true;
            }
        }

        return false;
    }

    private function getRating()
    {
        $percentage = ($this->score / $this->maxScore) * 100;

        if ($percentage >= 90) {
            return 'ممتاز';
        } else if ($percentage >= 80) {
            return 'جيد جداً';
        } else if ($percentage >= 70) {
            return 'جيد';
        } else if ($percentage >= 60) {
            return 'مقبول';
        } else {
            return 'يحتاج تحسين';
        }
    }
}
