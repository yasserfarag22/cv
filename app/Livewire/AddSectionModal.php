<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Resume;
use App\Services\SectionService;

class AddSectionModal extends Component
{
    public $resume;
    public $showModal = false;
    public $selectedType = '';
    public $sectionData = [];

    protected $sectionService;

    public function boot(SectionService $sectionService)
    {
        $this->sectionService = $sectionService;
    }

    public function mount(Resume $resume)
    {
        $this->resume = $resume;
    }

    public function openModal($type = null)
    {
        $this->selectedType = $type ?? '';
        $this->sectionData = [];
        $this->showModal = true;

        if ($type) {
            $this->initializeSectionData($type);
        }
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->reset(['selectedType', 'sectionData']);
        $this->resetValidation();
    }

    public function selectType($type)
    {
        $this->selectedType = $type;
        $this->initializeSectionData($type);
    }

    public function backToTypeSelection()
    {
        $this->selectedType = '';
        $this->sectionData = [];
        $this->resetValidation();
    }

    protected function initializeSectionData($type)
    {
        $this->sectionData = match($type) {
            'personal_info' => [
                'full_name' => auth()->user()->name ?? '',
                'email' => auth()->user()->email ?? '',
                'phone' => auth()->user()->profile->phone ?? '',
                'city' => auth()->user()->profile->city ?? '',
                'country' => auth()->user()->profile->country ?? '',
                'address' => '',
                'postal_code' => '',
                'date_of_birth' => '',
                'nationality' => '',
                'linkedin_url' => auth()->user()->profile->linkedin_url ?? '',
                'website_url' => auth()->user()->profile->website_url ?? '',
                'github_url' => '',
                'portfolio_url' => '',
            ],
            'experience' => [
                'job_title' => '',
                'company' => '',
                'location' => '',
                'start_date' => '',
                'end_date' => '',
                'is_current' => false,
                'description' => '',
                'employment_type' => 'full_time',
                'achievements' => [],
            ],
            'education' => [
                'degree' => '',
                'field_of_study' => '',
                'institution' => '',
                'location' => '',
                'start_date' => '',
                'end_date' => '',
                'is_current' => false,
                'grade' => '',
                'description' => '',
                'activities' => [],
            ],
            'skill' => [
                'name' => '',
                'level' => 'intermediate',
                'percentage' => 50,
                'category' => 'technical',
            ],
            'language' => [
                'name' => '',
                'proficiency' => 'professional',
            ],
            'certificate' => [
                'name' => '',
                'issuing_organization' => '',
                'issue_date' => '',
                'expiration_date' => '',
                'does_not_expire' => false,
                'credential_id' => '',
                'credential_url' => '',
                'description' => '',
            ],
            default => [],
        };
    }

    public function addAchievement()
    {
        $this->sectionData['achievements'][] = '';
    }

    public function removeAchievement($index)
    {
        unset($this->sectionData['achievements'][$index]);
        $this->sectionData['achievements'] = array_values($this->sectionData['achievements']);
    }

    public function addActivity()
    {
        $this->sectionData['activities'][] = '';
    }

    public function removeActivity($index)
    {
        unset($this->sectionData['activities'][$index]);
        $this->sectionData['activities'] = array_values($this->sectionData['activities']);
    }

    public function updatedSectionDataIsCurrentExperience()
    {
        if ($this->sectionData['is_current']) {
            $this->sectionData['end_date'] = null;
        }
    }

    public function updatedSectionDataIsCurrentEducation()
    {
        if ($this->sectionData['is_current']) {
            $this->sectionData['end_date'] = null;
        }
    }

    public function updatedSectionDataDoesNotExpire()
    {
        if ($this->sectionData['does_not_expire']) {
            $this->sectionData['expiration_date'] = null;
        }
    }

    public function addSection()
    {
        $this->validate($this->getValidationRules());

        try {
            $this->sectionService->addSection($this->resume, $this->selectedType, $this->sectionData);

            $this->dispatch('sectionAdded');
            $this->dispatch('$refresh');

            session()->flash('success', 'تم إضافة القسم بنجاح');
            $this->closeModal();

        } catch (\Exception $e) {
            session()->flash('error', 'حدث خطأ أثناء إضافة القسم: ' . $e->getMessage());
        }
    }

    protected function getValidationRules()
    {
        return match($this->selectedType) {
            'personal_info' => [
                'sectionData.full_name' => 'required|string|max:255',
                'sectionData.email' => 'required|email|max:255',
                'sectionData.phone' => 'nullable|string|max:20',
                'sectionData.city' => 'nullable|string|max:100',
                'sectionData.country' => 'nullable|string|max:100',
                'sectionData.address' => 'nullable|string|max:500',
                'sectionData.postal_code' => 'nullable|string|max:20',
                'sectionData.date_of_birth' => 'nullable|date|before:today',
                'sectionData.nationality' => 'nullable|string|max:100',
                'sectionData.linkedin_url' => 'nullable|url|max:255',
                'sectionData.website_url' => 'nullable|url|max:255',
                'sectionData.github_url' => 'nullable|url|max:255',
                'sectionData.portfolio_url' => 'nullable|url|max:255',
            ],
            'experience' => [
                'sectionData.job_title' => 'required|string|max:255',
                'sectionData.company' => 'required|string|max:255',
                'sectionData.location' => 'nullable|string|max:255',
                'sectionData.start_date' => 'required|date',
                'sectionData.end_date' => 'nullable|date|after:sectionData.start_date',
                'sectionData.is_current' => 'boolean',
                'sectionData.description' => 'nullable|string|max:2000',
                'sectionData.employment_type' => 'required|in:full_time,part_time,contract,freelance,internship',
                'sectionData.achievements' => 'nullable|array',
                'sectionData.achievements.*' => 'nullable|string|max:500',
            ],
            'education' => [
                'sectionData.degree' => 'required|string|max:255',
                'sectionData.field_of_study' => 'required|string|max:255',
                'sectionData.institution' => 'required|string|max:255',
                'sectionData.location' => 'nullable|string|max:255',
                'sectionData.start_date' => 'required|date',
                'sectionData.end_date' => 'nullable|date|after:sectionData.start_date',
                'sectionData.is_current' => 'boolean',
                'sectionData.grade' => 'nullable|string|max:50',
                'sectionData.description' => 'nullable|string|max:1000',
                'sectionData.activities' => 'nullable|array',
                'sectionData.activities.*' => 'nullable|string|max:500',
            ],
            'skill' => [
                'sectionData.name' => 'required|string|max:255',
                'sectionData.level' => 'required|in:beginner,intermediate,advanced,expert',
                'sectionData.percentage' => 'nullable|integer|min:0|max:100',
                'sectionData.category' => 'required|in:technical,soft,language,other',
            ],
            'language' => [
                'sectionData.name' => 'required|string|max:100',
                'sectionData.proficiency' => 'required|in:elementary,limited,professional,full_professional,native',
            ],
            'certificate' => [
                'sectionData.name' => 'required|string|max:255',
                'sectionData.issuing_organization' => 'required|string|max:255',
                'sectionData.issue_date' => 'required|date|before_or_equal:today',
                'sectionData.expiration_date' => 'nullable|date|after:sectionData.issue_date',
                'sectionData.does_not_expire' => 'boolean',
                'sectionData.credential_id' => 'nullable|string|max:255',
                'sectionData.credential_url' => 'nullable|url|max:255',
                'sectionData.description' => 'nullable|string|max:1000',
            ],
            default => [],
        };
    }

    public function getSectionLabel($type)
    {
        return match($type) {
            'personal_info' => 'المعلومات الشخصية',
            'experience' => 'خبرة عملية',
            'education' => 'مؤهل تعليمي',
            'skill' => 'مهارة',
            'language' => 'لغة',
            'certificate' => 'شهادة',
            default => 'قسم',
        };
    }

    public function render()
    {
        return view('livewire.add-section-modal');
    }
}
