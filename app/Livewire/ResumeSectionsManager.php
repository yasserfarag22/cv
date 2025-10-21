<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Resume;
use App\Models\ResumeSection;

class ResumeSectionsManager extends Component
{
    public $resume;
    public $sections = [];

    public function mount(Resume $resume)
    {
        $this->resume = $resume;
        $this->loadSections();
    }

    public function loadSections()
    {
        $this->sections = $this->resume->sections()
            ->with('sectionable')
            ->orderBy('sort_order')
            ->get()
            ->toArray();
    }

    public function toggleVisibility($sectionId)
    {
        $section = ResumeSection::find($sectionId);

        if ($section && $section->resume_id === $this->resume->id) {
            $section->update(['is_visible' => !$section->is_visible]);
            $this->loadSections();

            $this->dispatch('sectionUpdated');
        }
    }

    public function deleteSection($sectionId)
    {
        $section = ResumeSection::find($sectionId);

        if ($section && $section->resume_id === $this->resume->id) {
            $section->sectionable()->delete();
            $section->delete();

            $this->loadSections();
            $this->dispatch('sectionDeleted');
        }
    }

    public function moveUp($sectionId)
    {
        $section = ResumeSection::find($sectionId);

        if ($section && $section->resume_id === $this->resume->id) {
            $section->moveUp();
            $this->loadSections();
        }
    }

    public function moveDown($sectionId)
    {
        $section = ResumeSection::find($sectionId);

        if ($section && $section->resume_id === $this->resume->id) {
            $section->moveDown();
            $this->loadSections();
        }
    }

    public function render()
    {
        return view('livewire.resume-sections-manager');
    }
}
