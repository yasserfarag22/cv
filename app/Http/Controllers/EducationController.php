<?php


namespace App\Http\Controllers;

use App\Models\CV;
use App\Models\Education;
use Illuminate\Http\Request;

class EducationController extends Controller
{
    public function store(Request $request, CV $cv)
    {
        $validated = $request->validate([
            'degree' => 'required|string|max:255',
            'institution' => 'required|string|max:255',
            'field_of_study' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after:start_date',
            'is_current' => 'boolean',
            'grade' => 'nullable|string|max:50',
            'description' => 'nullable|string|max:1000',
        ]);

        $validated['order'] = $cv->educations()->max('order') + 1;

        $cv->educations()->create($validated);

        return back()->with('success', 'تم إضافة المؤهل الدراسي بنجاح!');
    }

    public function update(Request $request, CV $cv, Education $education)
    {
        $validated = $request->validate([
            'degree' => 'required|string|max:255',
            'institution' => 'required|string|max:255',
            'field_of_study' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after:start_date',
            'is_current' => 'boolean',
            'grade' => 'nullable|string|max:50',
            'description' => 'nullable|string|max:1000',
        ]);

        $education->update($validated);

        return back()->with('success', 'تم تحديث المؤهل الدراسي بنجاح!');
    }

    public function destroy(CV $cv, Education $education)
    {
        $education->delete();
        return back()->with('success', 'تم حذف المؤهل الدراسي بنجاح!');
    }
}
