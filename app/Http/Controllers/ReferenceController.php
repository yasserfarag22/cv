<?php


namespace App\Http\Controllers;

use App\Models\CV;
use App\Models\Reference;
use Illuminate\Http\Request;

class ReferenceController extends Controller
{
    public function store(Request $request, CV $cv)
    {
        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'job_title' => 'required|string|max:255',
            'company' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:20',
            'relationship' => 'nullable|string|max:255',
        ]);

        $validated['order'] = $cv->references()->max('order') + 1;

        $cv->references()->create($validated);

        return back()->with('success', 'تم إضافة المرجع بنجاح!');
    }

    public function update(Request $request, CV $cv, Reference $reference)
    {
        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'job_title' => 'required|string|max:255',
            'company' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:20',
            'relationship' => 'nullable|string|max:255',
        ]);

        $reference->update($validated);

        return back()->with('success', 'تم تحديث المرجع بنجاح!');
    }

    public function destroy(CV $cv, Reference $reference)
    {
        $reference->delete();
        return back()->with('success', 'تم حذف المرجع بنجاح!');
    }
}
