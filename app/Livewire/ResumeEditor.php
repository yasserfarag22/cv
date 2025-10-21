<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Resume;

class ResumeEditor extends Component
{
    public $resume;
    public $summary;
    public $editingSection = null;

    protected $listeners = ['sectionAdded' => '$refresh', 'sectionUpdated' => '$refresh'];

    public function mount(Resume $resume)
    {
        $this->resume = $resume;
        $this->summary = $resume->summary;
    }

    public function saveSummary()
    {
        $this->validate([
            'summary' => 'nullable|string|max:1000',
        ]);

        $this->resume->update(['summary' => $this->summary]);

        $this->dispatch('saved');
        session()->flash('message', 'تم حفظ النبذة التعريفية');
    }

    public function editSection($sectionId)
    {
        $this->editingSection = $sectionId;
    }

    public function cancelEdit()
    {
        $this->editingSection = null;
    }

    public function render()
    {
        $sections = $this->resume->sections()
            ->with('sectionable')
            ->where('is_visible', true)
            ->orderBy('sort_order')
            ->get();

        return view('livewire.resume-editor', [
            'sections' => $sections,
        ]);
    }
}
