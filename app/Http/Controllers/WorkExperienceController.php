<?php


namespace App\Http\Controllers;

use App\Models\CV;
use App\Models\WorkExperience;
use Illuminate\Http\Request;

class WorkExperienceController extends Controller
{
    public function store(Request $request, CV $cv)
    {
        $validated = $request->validate([
            'job_title' => 'required|string|max:255',
            'company_name' => 'required|string|max:255',
            'location' => 'nullable|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after:start_date',
            'is_current' => 'boolean',
            'description' => 'nullable|string|max:2000',
            'achievements' => 'nullable|array',
            'achievements.*' => 'string|max:500',
            'employment_type' => 'nullable|string|in:full-time,part-time,contract,freelance,internship',
        ]);

        $validated['order'] = $cv->experiences()->max('order') + 1;

        $cv->experiences()->create($validated);

        return back()->with('success', 'تم إضافة الخبرة العملية بنجاح!');
    }

    public function update(Request $request, CV $cv, WorkExperience $experience)
    {
        $validated = $request->validate([
            'job_title' => 'required|string|max:255',
            'company_name' => 'required|string|max:255',
            'location' => 'nullable|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after:start_date',
            'is_current' => 'boolean',
            'description' => 'nullable|string|max:2000',
            'achievements' => 'nullable|array',
            'achievements.*' => 'string|max:500',
            'employment_type' => 'nullable|string|in:full-time,part-time,contract,freelance,internship',
        ]);

        $experience->update($validated);

        return back()->with('success', 'تم تحديث الخبرة العملية بنجاح!');
    }

    public function destroy(CV $cv, WorkExperience $experience)
    {
        $experience->delete();
        return back()->with('success', 'تم حذف الخبرة العملية بنجاح!');
    }
}
