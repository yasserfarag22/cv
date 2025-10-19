<?php


namespace App\Http\Controllers;

use App\Models\CV;
use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function store(Request $request, CV $cv)
    {
        $validated = $request->validate([
            'project_name' => 'required|string|max:255',
            'description' => 'required|string|max:2000',
            'technologies_used' => 'nullable|array',
            'technologies_used.*' => 'string|max:100',
            'project_url' => 'nullable|url|max:500',
            'github_url' => 'nullable|url|max:500',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after:start_date',
            'is_ongoing' => 'boolean',
            'role' => 'nullable|string|max:255',
        ]);

        $validated['order'] = $cv->projects()->max('order') + 1;

        $cv->projects()->create($validated);

        return back()->with('success', 'تم إضافة المشروع بنجاح!');
    }

    public function update(Request $request, CV $cv, Project $project)
    {
        $validated = $request->validate([
            'project_name' => 'required|string|max:255',
            'description' => 'required|string|max:2000',
            'technologies_used' => 'nullable|array',
            'technologies_used.*' => 'string|max:100',
            'project_url' => 'nullable|url|max:500',
            'github_url' => 'nullable|url|max:500',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after:start_date',
            'is_ongoing' => 'boolean',
            'role' => 'nullable|string|max:255',
        ]);

        $project->update($validated);

        return back()->with('success', 'تم تحديث المشروع بنجاح!');
    }

    public function destroy(CV $cv, Project $project)
    {
        $project->delete();
        return back()->with('success', 'تم حذف المشروع بنجاح!');
    }
}
