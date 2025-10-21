<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Resume;

class ResumeLivePreview extends Component
{
    public $resume;

    protected $listeners = [
        'sectionAdded' => '$refresh',
        'sectionUpdated' => '$refresh',
        'sectionDeleted' => '$refresh',
        'saved' => '$refresh',
    ];

    public function mount(Resume $resume)
    {
        $this->resume = $resume;
    }

    public function render()
    {
        // Reload resume with all relationships
        $this->resume->load('sections.sectionable', 'template');

        $data = [
            'resume' => $this->resume,
            'personalInfo' => $this->resume->getPersonalInfo(),
            'experiences' => $this->resume->getExperiences(),
            'educations' => $this->resume->getEducations(),
            'skills' => $this->resume->getSkills(),
            'languages' => $this->resume->getLanguages(),
            'certificates' => $this->resume->getCertificates(),
            'customization' => $this->resume->customization ?? [],
        ];

        return view('livewire.resume-live-preview', $data);
    }
}
