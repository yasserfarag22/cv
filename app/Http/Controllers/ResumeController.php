<?php

namespace App\Http\Controllers;

use App\Models\Resume;
use App\Models\Template;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use App\Services\ResumeService;

class ResumeController extends Controller
{
    use AuthorizesRequests;

    protected $resumeService;

    public function __construct(ResumeService $resumeService)
    {
        $this->resumeService = $resumeService;
    }

    /**
     * Display a listing of resumes
     */
    public function index()
    {
        $resumes = Resume::where('user_id', auth()->id())
            ->with('template')
            ->withCount('sections')
            ->latest()
            ->paginate(12);

        return view('resumes.index', compact('resumes'));
    }

    /**
     * Show the form for creating a new resume
     */
    public function create()
    {
        $this->authorize('create', Resume::class);

        $templates = Template::active()->orderBy('sort_order')->get();
        $user = auth()->user();

        // Get user's remaining resume count
        $remainingResumes = $user->getRemainingResumesCount();
        $usagePercentage = $user->getResumeUsagePercentage();

        return view('resumes.create', compact('templates', 'remainingResumes', 'usagePercentage'));
    }

    /**
     * Store a newly created resume
     */
    public function store(Request $request)
    {
        $this->authorize('create', Resume::class);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'template_id' => 'required|exists:templates,id',
            'job_title' => 'nullable|string|max:255',
            'summary' => 'nullable|string|max:1000',
        ]);

        $resume = $this->resumeService->createResume(auth()->user(), $validated);

        return redirect()
            ->route('resumes.edit', $resume)
            ->with('success', 'تم إنشاء السيرة الذاتية بنجاح! ابدأ في إضافة معلوماتك');
    }

    /**
     * Display the specified resume
     */
    public function show(Resume $resume)
    {
        $this->authorize('view', $resume);

        $resume->load('sections.sectionable', 'template');
        $stats = $this->resumeService->getResumeStats($resume);

        return view('resumes.show', compact('resume', 'stats'));
    }

    /**
     * Show the form for editing the resume
     */
    public function edit(Resume $resume)
    {
        $this->authorize('update', $resume);

        $resume->load('sections.sectionable');
        $templates = Template::active()->orderBy('sort_order')->get();
        $stats = $this->resumeService->getResumeStats($resume);

        return view('resumes.edit', compact('resume', 'templates', 'stats'));
    }

    /**
     * Update the specified resume
     */
    public function update(Request $request, Resume $resume)
    {
        $this->authorize('update', $resume);

        $validated = $request->validate([
            'title' => 'sometimes|required|string|max:255',
            'template_id' => 'sometimes|required|exists:templates,id',
            'job_title' => 'nullable|string|max:255',
            'summary' => 'nullable|string|max:1000',
            'customization' => 'nullable|array',
        ]);

        $this->resumeService->updateResume($resume, $validated);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'تم الحفظ تلقائياً',
            ]);
        }

        return redirect()
            ->route('resumes.edit', $resume)
            ->with('success', 'تم تحديث السيرة الذاتية بنجاح');
    }

    /**
     * Remove the specified resume
     */
    public function destroy(Resume $resume)
    {
        $this->authorize('delete', $resume);

        $title = $resume->title;
        $this->resumeService->deleteResume($resume);

        return redirect()
            ->route('resumes.index')
            ->with('success', "تم حذف السيرة الذاتية \"{$title}\" بنجاح");
    }

    /**
     * Duplicate the specified resume
     */
    public function duplicate(Resume $resume)
    {
        $this->authorize('duplicate', $resume);

        $newResume = $this->resumeService->duplicateResume($resume);

        return redirect()
            ->route('resumes.edit', $newResume)
            ->with('success', 'تم نسخ السيرة الذاتية بنجاح');
    }

    /**
     * Toggle public status
     */
    public function togglePublic(Resume $resume)
    {
        $this->authorize('publish', $resume);

        $this->resumeService->togglePublic($resume);

        $message = $resume->fresh()->is_public
            ? 'تم نشر السيرة الذاتية. يمكن للآخرين عرضها الآن'
            : 'تم إلغاء نشر السيرة الذاتية';

        return redirect()
            ->back()
            ->with('success', $message);
    }

    /**
     * Change resume template
     */
    public function changeTemplate(Request $request, Resume $resume)
    {
        $this->authorize('changeTemplate', $resume);

        $validated = $request->validate([
            'template_id' => 'required|exists:templates,id',
        ]);

        $template = Template::findOrFail($validated['template_id']);
        $this->resumeService->changeTemplate($resume, $template);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'تم تغيير القالب بنجاح',
            ]);
        }

        return redirect()
            ->back()
            ->with('success', 'تم تغيير القالب بنجاح');
    }

    /**
     * Preview resume
     */
    public function preview(Resume $resume)
    {
        $this->authorize('view', $resume);

        $resume->load('sections.sectionable', 'template');
        $data = $this->resumeService->exportResumeData($resume);

        return view('resumes.preview', compact('resume', 'data'));
    }

    /**
     * Download resume data as JSON
     */
    public function downloadData(Resume $resume)
    {
        $this->authorize('export', $resume);

        $data = $this->resumeService->exportResumeData($resume);

        return response()->json($data)
            ->header('Content-Disposition', 'attachment; filename="resume-' . $resume->slug . '.json"');
    }
}

