<?php

namespace App\Http\Controllers;

use App\Models\CV;
use App\Services\ATSScoreService;
use Illuminate\Http\Request;

class ATSController extends Controller
{
    public function checkScore(CV $cv)
    {
        $this->authorize('view', $cv);

        $scoreService = new ATSScoreService($cv);
        $result = $scoreService->calculateScore();

        return response()->json($result);
    }

    public function analyzeKeywords(Request $request)
    {
        $jobDescription = $request->input('job_description');

        // Simple keyword extraction
        $keywords = $this->extractKeywords($jobDescription);

        return response()->json([
            'keywords' => $keywords,
            'message' => 'تأكد من تضمين هذه الكلمات في سيرتك الذاتية'
        ]);
    }

    private function extractKeywords($text)
    {
        // Remove common words
        $stopWords = [
            'the', 'a', 'an', 'and', 'or', 'but', 'in', 'on', 'at', 'to', 'for',
            'of', 'with', 'as', 'by', 'from', 'this', 'that', 'these', 'those',
            'is', 'are', 'was', 'were', 'be', 'been', 'being'
        ];

        // Convert to lowercase and split into words
        $words = preg_split('/\W+/', strtolower($text));

        // Count word frequency
        $wordCount = array_count_values(array_filter($words, function($word) use ($stopWords) {
            return strlen($word) > 3 && !in_array($word, $stopWords);
        }));

        // Sort by frequency
        arsort($wordCount);

        // Return top 15 keywords
        return array_slice(array_keys($wordCount), 0, 15);
    }

    public function optimizationTips(CV $cv)
    {
        $this->authorize('view', $cv);

        $tips = [
            [
                'title' => 'استخدم كلمات مفتاحية من الوظيفة',
                'description' => 'اقرأ وصف الوظيفة وأدرج الكلمات المفتاحية ذات الصلة في سيرتك الذاتية',
                'icon' => '🔑'
            ],
            [
                'title' => 'تجنب التنسيقات المعقدة',
                'description' => 'لا تستخدم جداول، أعمدة، أو صور معقدة. استخدم القالب ATS-Friendly',
                'icon' => '⚠️'
            ],
            [
                'title' => 'استخدم خطوط قياسية',
                'description' => 'التزم بخطوط Arial أو Calibri أو Times New Roman',
                'icon' => '🔤'
            ],
            [
                'title' => 'احفظ كـ PDF أو DOCX',
                'description' => 'معظم أنظمة ATS تتعامل بشكل أفضل مع PDF أو Word',
                'icon' => '📄'
            ],
            [
                'title' => 'رتب حسب الأهمية',
                'description' => 'ضع أحدث خبراتك أولاً (Reverse Chronological)',
                'icon' => '📅'
            ],
            [
                'title' => 'استخدم أفعال إنجاز',
                'description' => 'ابدأ كل نقطة بفعل قوي مثل: طورت، أدرت، حققت',
                'icon' => '💪'
            ],
            [
                'title' => 'أضف أرقاماً وإنجازات',
                'description' => 'استخدم أرقاماً محددة: "زدت المبيعات 25%" أفضل من "حسنت المبيعات"',
                'icon' => '📊'
            ],
            [
                'title' => 'لا تستخدم اختصارات غير واضحة',
                'description' => 'اكتب المسميات كاملة في المرة الأولى، ثم استخدم الاختصار',
                'icon' => '❌'
            ]
        ];

        return response()->json(['tips' => $tips]);
    }
}
