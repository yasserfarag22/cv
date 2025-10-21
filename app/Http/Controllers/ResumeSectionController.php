<?php

namespace App\Http\Controllers;

use App\Models\Resume;
use App\Models\ResumeSection;
use App\Services\SectionService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use App\Http\Requests\StorePersonalInfoRequest;
use App\Http\Requests\StoreExperienceRequest;
use App\Http\Requests\StoreEducationRequest;
use App\Http\Requests\StoreSkillRequest;
use App\Http\Requests\StoreLanguageRequest;
use App\Http\Requests\StoreCertificateRequest;

class ResumeSectionController extends Controller
{
    use AuthorizesRequests;
    protected $sectionService;

    public function __construct(SectionService $sectionService)
    {
        $this->sectionService = $sectionService;
    }

    /**
     * Store a new section
     */
    public function store(Request $request, Resume $resume)
    {
        $this->authorize('addSection', $resume);

        // Validate section type
        $request->validate([
            'section_type' => 'required|in:personal_info,experience,education,skill,language,certificate',
            'data' => 'required|array',
        ]);

        $sectionType = $request->input('section_type');
        $data = $request->input('data');

        // Additional validation based on section type
        $this->validateSectionData($request, $sectionType);

        try {
            $section = $this->sectionService->addSection($resume, $sectionType, $data);

            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'تم إضافة القسم بنجاح',
                    'section' => $section->load('sectionable'),
                ]);
            }

            return redirect()
                ->back()
                ->with('success', 'تم إضافة القسم بنجاح');
        } catch (\Exception $e) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'حدث خطأ أثناء إضافة القسم',
                ], 422);
            }

            return redirect()
                ->back()
                ->with('error', 'حدث خطأ أثناء إضافة القسم')
                ->withInput();
        }
    }

    /**
     * Update a section
     */
    public function update(Request $request, Resume $resume, ResumeSection $section)
    {
        $this->authorize('update', $resume);

        $request->validate([
            'data' => 'required|array',
        ]);

        $data = $request->input('data');

        // Additional validation based on section type
        $this->validateSectionData($request, $section->section_type);

        try {
            $updatedSection = $this->sectionService->updateSection($section, $data);

            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'تم تحديث القسم بنجاح',
                    'section' => $updatedSection,
                ]);
            }

            return redirect()
                ->back()
                ->with('success', 'تم تحديث القسم بنجاح');
        } catch (\Exception $e) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'حدث خطأ أثناء تحديث القسم',
                ], 422);
            }

            return redirect()
                ->back()
                ->with('error', 'حدث خطأ أثناء تحديث القسم');
        }
    }

    /**
     * Delete a section
     */
    public function destroy(Resume $resume, ResumeSection $section)
    {
        $this->authorize('update', $resume);

        try {
            $this->sectionService->deleteSection($section);

            if (request()->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'تم حذف القسم بنجاح',
                ]);
            }

            return redirect()
                ->back()
                ->with('success', 'تم حذف القسم بنجاح');
        } catch (\Exception $e) {
            if (request()->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'حدث خطأ أثناء حذف القسم',
                ], 422);
            }

            return redirect()
                ->back()
                ->with('error', 'حدث خطأ أثناء حذف القسم');
        }
    }

    /**
     * Reorder sections
     */
    public function reorder(Request $request, Resume $resume)
    {
        $this->authorize('update', $resume);

        $validated = $request->validate([
            'sections' => 'required|array',
            'sections.*' => 'exists:resume_sections,id',
        ]);

        try {
            $this->sectionService->reorderSections($resume, $validated['sections']);

            return response()->json([
                'success' => true,
                'message' => 'تم إعادة ترتيب الأقسام بنجاح',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ أثناء إعادة الترتيب',
            ], 422);
        }
    }

    /**
     * Toggle section visibility
     */
    public function toggleVisibility(Resume $resume, ResumeSection $section)
    {
        $this->authorize('update', $resume);

        try {
            $updatedSection = $this->sectionService->toggleVisibility($section);

            if (request()->ajax()) {
                return response()->json([
                    'success' => true,
                    'is_visible' => $updatedSection->is_visible,
                    'message' => $updatedSection->is_visible ? 'تم إظهار القسم' : 'تم إخفاء القسم',
                ]);
            }

            return redirect()
                ->back()
                ->with('success', 'تم تحديث حالة القسم بنجاح');
        } catch (\Exception $e) {
            if (request()->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'حدث خطأ',
                ], 422);
            }

            return redirect()->back()->with('error', 'حدث خطأ');
        }
    }

    /**
     * Move section up
     */
    public function moveUp(Resume $resume, ResumeSection $section)
    {
        $this->authorize('update', $resume);

        $success = $this->sectionService->moveSectionUp($section);

        if (request()->ajax()) {
            return response()->json([
                'success' => $success,
                'message' => $success ? 'تم تحريك القسم لأعلى' : 'القسم في أعلى القائمة بالفعل',
            ]);
        }

        return redirect()->back();
    }

    /**
     * Move section down
     */
    public function moveDown(Resume $resume, ResumeSection $section)
    {
        $this->authorize('update', $resume);

        $success = $this->sectionService->moveSectionDown($section);

        if (request()->ajax()) {
            return response()->json([
                'success' => $success,
                'message' => $success ? 'تم تحريك القسم لأسفل' : 'القسم في أسفل القائمة بالفعل',
            ]);
        }

        return redirect()->back();
    }

    /**
     * Get available section types
     */
    public function availableTypes(Resume $resume)
    {
        $this->authorize('view', $resume);

        $types = $this->sectionService->getAvailableSectionTypes();

        return response()->json($types);
    }

    /**
     * Validate section data based on type
     */
    protected function validateSectionData(Request $request, string $type)
    {
        $rules = $this->getValidationRules($type);

        $request->validate(['data' => $rules]);
    }

    /**
     * Get validation rules for section type
     */
    protected function getValidationRules(string $type): array
    {
        return match($type) {
            'personal_info' => [
                'full_name' => 'required|string|max:255',
                'email' => 'required|email',
                'phone' => 'nullable|string|max:20',
                'city' => 'nullable|string|max:100',
                'country' => 'nullable|string|max:100',
            ],
            'experience' => [
                'job_title' => 'required|string|max:255',
                'company' => 'required|string|max:255',
                'start_date' => 'required|date',
                'end_date' => 'nullable|date|after:data.start_date',
                'is_current' => 'boolean',
            ],
            'education' => [
                'degree' => 'required|string|max:255',
                'field_of_study' => 'required|string|max:255',
                'institution' => 'required|string|max:255',
                'start_date' => 'required|date',
                'end_date' => 'nullable|date|after:data.start_date',
            ],
            'skill' => [
                'name' => 'required|string|max:255',
                'level' => 'required|in:beginner,intermediate,advanced,expert',
                'category' => 'required|in:technical,soft,language,other',
            ],
            'language' => [
                'name' => 'required|string|max:100',
                'proficiency' => 'required|in:elementary,limited,professional,full_professional,native',
            ],
            'certificate' => [
                'name' => 'required|string|max:255',
                'issuing_organization' => 'required|string|max:255',
                'issue_date' => 'required|date|before_or_equal:today',
            ],
            default => [],
        };
    }
}
