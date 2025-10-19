<?php


namespace App\Http\Controllers;

use App\Models\CV;
use App\Models\Skill;
use Illuminate\Http\Request;

class SkillController extends Controller
{
    public function store(Request $request, CV $cv)
    {
        $validated = $request->validate([
            'skill_name' => 'required|string|max:255',
            'proficiency_level' => 'required|in:beginner,intermediate,advanced,expert',
            'category' => 'required|in:technical,soft,language,other',
            'years_of_experience' => 'nullable|integer|min:0|max:50',
        ]);

        $validated['order'] = $cv->skills()->max('order') + 1;

        $cv->skills()->create($validated);

        return back()->with('success', 'تم إضافة المهارة بنجاح!');
    }

    public function update(Request $request, CV $cv, Skill $skill)
    {
        $validated = $request->validate([
            'skill_name' => 'required|string|max:255',
            'proficiency_level' => 'required|in:beginner,intermediate,advanced,expert',
            'category' => 'required|in:technical,soft,language,other',
            'years_of_experience' => 'nullable|integer|min:0|max:50',
        ]);

        $skill->update($validated);

        return back()->with('success', 'تم تحديث المهارة بنجاح!');
    }

    public function destroy(CV $cv, Skill $skill)
    {
        $skill->delete();
        return back()->with('success', 'تم حذف المهارة بنجاح!');
    }
}
