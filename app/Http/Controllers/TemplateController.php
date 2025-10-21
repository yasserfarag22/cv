<?php

namespace App\Http\Controllers;

use App\Models\Template;
use App\Models\Resume;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;

class TemplateController extends Controller
{
    use AuthorizesRequests;
    public function index(Request $request)
    {
        $query = Template::active()->orderBy('sort_order');

        // Filter by category
        if ($request->has('category') && $request->category !== 'all') {
            $query->where('category', $request->category);
        }

        // Filter by type (free/premium)
        if ($request->has('type')) {
            if ($request->type === 'free') {
                $query->where('is_premium', false);
            } elseif ($request->type === 'premium') {
                $query->where('is_premium', true);
            }
        }

        // Search
        if ($request->has('search') && $request->search) {
            $query->where(function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                    ->orWhere('description', 'like', '%' . $request->search . '%');
            });
        }

        $templates = $query->paginate(12);

        $categories = [
            'all' => 'الكل',
            'classic' => 'كلاسيكي',
            'modern' => 'عصري',
            'creative' => 'إبداعي',
            'ats' => 'متوافق مع ATS',
        ];

        // Get popular templates for sidebar
        $popularTemplates = Template::active()
            ->orderByDesc('downloads_count')
            ->limit(5)
            ->get();

        return view('templates.index', compact('templates', 'categories', 'popularTemplates'));
    }

    /**
     * Display the specified template
     */
    public function show(Template $template)
    {
        $this->authorize('view', $template);

        // Get similar templates
        $similarTemplates = Template::active()
            ->where('category', $template->category)
            ->where('id', '!=', $template->id)
            ->orderBy('sort_order')
            ->take(4)
            ->get();

        // Get user's resumes if authenticated
        $userResumes = auth()->check()
            ? auth()->user()->resumes()->latest()->get()
            : collect();

        return view('templates.show', compact('template', 'similarTemplates', 'userResumes'));
    }

    /**
     * Preview template with sample data
     */
    public function preview(Template $template)
    {
        $this->authorize('view', $template);

        // Load sample data for preview
        $sampleData = $this->getSampleData();

        return view('templates.preview', compact('template', 'sampleData'));
    }

    /**
     * Apply template to resume
     */
    public function apply(Request $request, Template $template)
    {
        $this->authorize('use', $template);

        $validated = $request->validate([
            'resume_id' => 'required|exists:resumes,id',
        ]);

        $resume = auth()->user()->resumes()->findOrFail($validated['resume_id']);

        $resume->update([
            'template_id' => $template->id,
        ]);

        $template->incrementDownloads();

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'تم تطبيق القالب بنجاح',
                'redirect' => route('resumes.edit', $resume),
            ]);
        }

        return redirect()
            ->route('resumes.edit', $resume)
            ->with('success', 'تم تطبيق القالب بنجاح');
    }

    /**
     * Get templates by category (AJAX)
     */
    public function byCategory(Request $request, string $category)
    {
        $templates = Template::active()
            ->where('category', $category)
            ->orderBy('sort_order')
            ->get();

        return response()->json($templates);
    }

    /**
     * Search templates (AJAX)
     */
    public function search(Request $request)
    {
        $query = $request->input('q');

        $templates = Template::active()
            ->where(function($q) use ($query) {
                $q->where('name', 'like', '%' . $query . '%')
                    ->orWhere('description', 'like', '%' . $query . '%');
            })
            ->orderBy('sort_order')
            ->limit(10)
            ->get();

        return response()->json($templates);
    }

    /**
     * Get sample data for template preview
     */
    protected function getSampleData(): array
    {
        return [
            'personal_info' => [
                'full_name' => 'ياسر فرج عبد الحميد',
                'email' => 'yasser@example.com',
                'phone' => '+20 123 456 7890',
                'city' => 'القاهرة',
                'country' => 'مصر',
                'linkedin_url' => 'https://linkedin.com/in/yasser',
                'website_url' => 'https://yasser-portfolio.com',
            ],
            'summary' => 'مطور برمجيات محترف يتمتع بخبرة تزيد عن 5 سنوات في تطوير تطبيقات الويب باستخدام Laravel و React. شغوف بكتابة كود نظيف وقابل للصيانة، مع خبرة قوية في تصميم وتطوير أنظمة معقدة وقابلة للتوسع.',
            'experiences' => [
                [
                    'job_title' => 'مطور Full Stack Senior',
                    'company' => 'شركة التقنية المتقدمة',
                    'location' => 'القاهرة، مصر',
                    'start_date' => '2021-01-01',
                    'end_date' => null,
                    'is_current' => true,
                    'description' => 'قيادة فريق التطوير في بناء منصة SaaS باستخدام Laravel و Vue.js. تطوير وصيانة أكثر من 20 API endpoint. تحسين أداء التطبيق بنسبة 40%.',
                    'achievements' => [
                        'تطوير نظام إدارة متكامل خدم أكثر من 5000 مستخدم',
                        'تحسين سرعة تحميل الصفحات بنسبة 50%',
                        'قيادة فريق من 5 مطورين',
                    ],
                ],
                [
                    'job_title' => 'مطور Full Stack',
                    'company' => 'شركة البرمجيات الحديثة',
                    'location' => 'القاهرة، مصر',
                    'start_date' => '2019-03-01',
                    'end_date' => '2020-12-31',
                    'is_current' => false,
                    'description' => 'تطوير تطبيقات ويب متقدمة باستخدام Laravel و React. العمل ضمن فريق Agile لتطوير منصة تجارة إلكترونية.',
                    'achievements' => [
                        'تطوير نظام دفع آمن متكامل',
                        'تنفيذ نظام إشعارات فوري',
                    ],
                ],
            ],
            'educations' => [
                [
                    'degree' => 'بكالوريوس',
                    'field_of_study' => 'علوم الحاسب',
                    'institution' => 'جامعة القاهرة',
                    'location' => 'القاهرة، مصر',
                    'start_date' => '2015-09-01',
                    'end_date' => '2019-06-30',
                    'grade' => 'ممتاز مع مرتبة الشرف',
                    'description' => 'التخصص في هندسة البرمجيات وقواعد البيانات',
                ],
            ],
            'skills' => [
                ['name' => 'Laravel', 'level' => 'expert', 'percentage' => 95, 'category' => 'technical'],
                ['name' => 'PHP', 'level' => 'expert', 'percentage' => 90, 'category' => 'technical'],
                ['name' => 'React.js', 'level' => 'advanced', 'percentage' => 85, 'category' => 'technical'],
                ['name' => 'JavaScript', 'level' => 'advanced', 'percentage' => 85, 'category' => 'technical'],
                ['name' => 'MySQL', 'level' => 'advanced', 'percentage' => 80, 'category' => 'technical'],
                ['name' => 'Git', 'level' => 'advanced', 'percentage' => 85, 'category' => 'technical'],
                ['name' => 'قيادة الفريق', 'level' => 'advanced', 'percentage' => 80, 'category' => 'soft'],
                ['name' => 'حل المشكلات', 'level' => 'expert', 'percentage' => 90, 'category' => 'soft'],
            ],
            'languages' => [
                ['name' => 'العربية', 'proficiency' => 'native'],
                ['name' => 'الإنجليزية', 'proficiency' => 'full_professional'],
                ['name' => 'الفرنسية', 'proficiency' => 'limited'],
            ],
            'certificates' => [
                [
                    'name' => 'AWS Certified Developer',
                    'issuing_organization' => 'Amazon Web Services',
                    'issue_date' => '2022-06-01',
                    'expiration_date' => '2025-06-01',
                    'credential_id' => 'AWS-123456',
                    'credential_url' => 'https://aws.amazon.com/verify/123456',
                ],
                [
                    'name' => 'Laravel Certified Developer',
                    'issuing_organization' => 'Laravel',
                    'issue_date' => '2021-03-01',
                    'does_not_expire' => true,
                    'credential_url' => 'https://laravel.com/certification/123456',
                ],
            ],
        ];
    }
}
