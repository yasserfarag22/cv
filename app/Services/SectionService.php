<?php

namespace App\Services;

use App\Models\Resume;
use App\Models\ResumeSection;
use App\Models\PersonalInfo;
use App\Models\Experience;
use App\Models\Education;
use App\Models\Skill;
use App\Models\Language;
use App\Models\Certificate;
use Illuminate\Support\Facades\DB;

class SectionService
{
    /**
     * Add section to resume
     */
    public function addSection(Resume $resume, string $type, array $data): ResumeSection
    {
        return DB::transaction(function () use ($resume, $type, $data) {
            // Create the sectionable model
            $sectionable = $this->createSectionable($type, $data);

            // Get next sort order
            $sortOrder = $resume->sections()->max('sort_order') + 1;

            // Create resume section
            $section = ResumeSection::create([
                'resume_id' => $resume->id,
                'section_type' => $type,
                'sectionable_id' => $sectionable->id,
                'sectionable_type' => get_class($sectionable),
                'sort_order' => $sortOrder,
                'is_visible' => true,
            ]);

            return $section->load('sectionable');
        });
    }

    /**
     * Update section
     */
    public function updateSection(ResumeSection $section, array $data): ResumeSection
    {
        DB::transaction(function () use ($section, $data) {
            $section->sectionable->update($data);
        });

        return $section->fresh('sectionable');
    }

    /**
     * Delete section
     */
    public function deleteSection(ResumeSection $section): bool
    {
        return DB::transaction(function () use ($section) {
            $section->sectionable->delete();
            return $section->delete();
        });
    }

    /**
     * Reorder sections
     */
    public function reorderSections(Resume $resume, array $sectionIds): void
    {
        DB::transaction(function () use ($resume, $sectionIds) {
            foreach ($sectionIds as $order => $sectionId) {
                ResumeSection::where('id', $sectionId)
                    ->where('resume_id', $resume->id)
                    ->update(['sort_order' => $order]);
            }
        });
    }

    /**
     * Toggle section visibility
     */
    public function toggleVisibility(ResumeSection $section): ResumeSection
    {
        $section->toggleVisibility();
        return $section->fresh();
    }

    /**
     * Move section up
     */
    public function moveSectionUp(ResumeSection $section): bool
    {
        return $section->moveUp();
    }

    /**
     * Move section down
     */
    public function moveSectionDown(ResumeSection $section): bool
    {
        return $section->moveDown();
    }

    /**
     * Create sectionable model based on type
     */
    protected function createSectionable(string $type, array $data)
    {
        return match($type) {
            'personal_info' => PersonalInfo::create($data),
            'experience' => Experience::create($data),
            'education' => Education::create($data),
            'skill' => Skill::create($data),
            'language' => Language::create($data),
            'certificate' => Certificate::create($data),
            default => throw new \InvalidArgumentException("Invalid section type: {$type}"),
        };
    }

    /**
     * Get section type label
     */
    public function getSectionTypeLabel(string $type): string
    {
        return match($type) {
            'personal_info' => 'المعلومات الشخصية',
            'experience' => 'الخبرات العملية',
            'education' => 'التعليم',
            'skill' => 'المهارات',
            'language' => 'اللغات',
            'certificate' => 'الشهادات',
            default => $type,
        };
    }

    /**
     * Get available section types
     */
    public function getAvailableSectionTypes(): array
    {
        return [
            'personal_info' => [
                'label' => 'المعلومات الشخصية',
                'icon' => 'user',
                'single' => true, // Only one allowed
            ],
            'experience' => [
                'label' => 'الخبرات العملية',
                'icon' => 'briefcase',
                'single' => false,
            ],
            'education' => [
                'label' => 'التعليم',
                'icon' => 'graduation-cap',
                'single' => false,
            ],
            'skill' => [
                'label' => 'المهارات',
                'icon' => 'star',
                'single' => false,
            ],
            'language' => [
                'label' => 'اللغات',
                'icon' => 'globe',
                'single' => false,
            ],
            'certificate' => [
                'label' => 'الشهادات',
                'icon' => 'award',
                'single' => false,
            ],
        ];
    }

    /**
     * Validate section data
     */
    public function validateSectionData(string $type, array $data): bool
    {
        // Additional validation logic if needed
        return true;
    }
}
