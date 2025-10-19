<?php

// app/Http/Controllers/CVController.php

namespace App\Http\Controllers;

use App\Models\CV;
use App\Models\Template;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Gate;

class CVController extends Controller
{
    public function index()
    {
        $cvs = auth()->user()->cvs()
            ->with(['template', 'personalInfo'])
            ->latest()
            ->paginate(10);

        return view('dashboard.cv.index', compact('cvs'));
    }

    public function create()
    {
        $templates = Template::where('is_active', true)->get();
        return view('dashboard.cv.create', compact('templates'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'template_id' => 'required|exists:templates,id'
        ]);

        $template = Template::find($validated['template_id']);

        $cv = auth()->user()->cvs()->create([
            'title' => $validated['title'],
            'template_id' => $validated['template_id'],
            'slug' => Str::slug($validated['title']) . '-' . Str::random(8),
            'status' => 'draft',
            'is_ats_friendly' => $template->is_ats_friendly
        ]);

        // Create empty personal info with user's data
        $cv->personalInfo()->create([
            'full_name' => auth()->user()->name,
            'email' => auth()->user()->email,
        ]);

        return redirect()->route('cv.edit', $cv->slug)
            ->with('success', 'تم إنشاء السيرة الذاتية بنجاح! يمكنك البدء في تعبئة البيانات.');
    }

//    public function show(CV $cv)
//    {
//        Gate::authorize('view', $cv);
//
//        $cv->load([
//            'personalInfo',
//            'educations',
//            'experiences',
//            'skills',
//            'certifications',
//            'languages',
//            'projects',
//            'references'
//        ]);
//
//        return view('dashboard.cv.show', compact('cv'));
//    }

    public function edit(CV $cv)
    {
        Gate::authorize('update', $cv);

        $templates = Template::where('is_active', true)->get();

        $cv->load([
            'personalInfo',
            'educations',
            'experiences',
            'skills',
            'certifications',
            'languages',
            'projects',
            'references'
        ]);

        return view('dashboard.cv.edit', compact('cv', 'templates'));
    }

    public function update(Request $request, CV $cv)
    {
        Gate::authorize('update', $cv);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'template_id' => 'required|exists:templates,id',
            'status' => 'in:draft,published,archived'
        ]);

        $cv->update($validated);

        if ($validated['status'] === 'published' && !$cv->published_at) {
            $cv->publish();
        }

        return redirect()->route('cv.edit', $cv->slug)
            ->with('success', 'تم تحديث السيرة الذاتية بنجاح!');
    }

    public function destroy(CV $cv)
    {
        Gate::authorize('delete', $cv);

        $cv->delete();

        return redirect()->route('cv.index')
            ->with('success', 'تم حذف السيرة الذاتية بنجاح!');
    }

    public function preview(CV $cv)
    {
        Gate::authorize('view', $cv);

        $cv->load([
            'personalInfo',
            'educations',
            'experiences',
            'skills',
            'certifications',
            'languages',
            'projects',
            'references',
            'template'
        ]);

        $templateView = 'templates.' . $cv->template->slug;

        return view($templateView, compact('cv'));
    }

    public function duplicate(CV $cv)
    {
        Gate::authorize('view', $cv);

        $newCv = $cv->replicate();
        $newCv->title = $cv->title . ' (نسخة)';
        $newCv->slug = Str::slug($newCv->title) . '-' . Str::random(8);
        $newCv->status = 'draft';
        $newCv->published_at = null;
        $newCv->save();

        // Copy all related data
        if ($cv->personalInfo) {
            $newCv->personalInfo()->create($cv->personalInfo->toArray());
        }

        foreach ($cv->educations as $education) {
            $newCv->educations()->create($education->toArray());
        }

        foreach ($cv->experiences as $experience) {
            $newCv->experiences()->create($experience->toArray());
        }

        foreach ($cv->skills as $skill) {
            $newCv->skills()->create($skill->toArray());
        }

        foreach ($cv->certifications as $cert) {
            $newCv->certifications()->create($cert->toArray());
        }

        foreach ($cv->languages as $language) {
            $newCv->languages()->create($language->toArray());
        }

        foreach ($cv->projects as $project) {
            $newCv->projects()->create($project->toArray());
        }

        foreach ($cv->references as $reference) {
            $newCv->references()->create($reference->toArray());
        }

        return redirect()->route('cv.edit', $newCv->slug)
            ->with('success', 'تم نسخ السيرة الذاتية بنجاح!');
    }
}
