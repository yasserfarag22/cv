<?php

namespace App\Services;

use App\Models\Resume;
use App\Models\User;
use App\Models\Template;
use Illuminate\Support\Facades\DB;

class ResumeService
{
    /**
     * Create a new resume
     */
    public function createResume(User $user, array $data): Resume
    {
        return DB::transaction(function () use ($user, $data) {
            $resume = $user->resumes()->create([
                'title' => $data['title'],
                'template_id' => $data['template_id'],
                'job_title' => $data['job_title'] ?? null,
                'summary' => $data['summary'] ?? null,
            ]);

            // Initialize with default sections
            $this->initializeDefaultSections($resume);

            return $resume->fresh();
        });
    }

    /**
     * Update resume
     */
    public function updateResume(Resume $resume, array $data): Resume
    {
        $resume->update($data);
        return $resume->fresh();
    }

    /**
     * Duplicate resume
     */
    public function duplicateResume(Resume $resume): Resume
    {
        return DB::transaction(function () use ($resume) {
            return $resume->duplicate();
        });
    }

    /**
     * Delete resume
     */
    public function deleteResume(Resume $resume): bool
    {
        return DB::transaction(function () use ($resume) {
            // Sections will be deleted automatically via model boot method
            return $resume->delete();
        });
    }

    /**
     * Change template
     */
    public function changeTemplate(Resume $resume, Template $template): Resume
    {
        $resume->update(['template_id' => $template->id]);
        $template->incrementDownloads();

        return $resume->fresh();
    }

    /**
     * Toggle public status
     */
    public function togglePublic(Resume $resume): Resume
    {
        $resume->update(['is_public' => !$resume->is_public]);
        return $resume->fresh();
    }

    /**
     * Get resume statistics
     */
    public function getResumeStats(Resume $resume): array
    {
        return [
            'total_sections' => $resume->sections()->count(),
            'visible_sections' => $resume->sections()->where('is_visible', true)->count(),
            'completion_percentage' => $resume->completion_percentage,
            'views_count' => $resume->views_count,
            'last_exported' => $resume->last_exported_at,
            'is_complete' => $resume->isComplete(),
        ];
    }

    /**
     * Initialize default sections for new resume
     */
    protected function initializeDefaultSections(Resume $resume): void
    {
        // Can add default empty sections here if needed
        // For now, sections will be added manually by user
    }

    /**
     * Export resume data
     */
    public function exportResumeData(Resume $resume): array
    {
        return [
            'title' => $resume->title,
            'job_title' => $resume->job_title,
            'summary' => $resume->summary,
            'personal_info' => $resume->getPersonalInfo(),
            'experiences' => $resume->getExperiences()->toArray(),
            'educations' => $resume->getEducations()->toArray(),
            'skills' => $resume->getSkills()->toArray(),
            'languages' => $resume->getLanguages()->toArray(),
            'certificates' => $resume->getCertificates()->toArray(),
            'template' => $resume->template->only(['name', 'category']),
            'customization' => $resume->customization,
        ];
    }
}
