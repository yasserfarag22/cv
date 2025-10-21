<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreSkillRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'level' => ['required', 'in:beginner,intermediate,advanced,expert'],
            'percentage' => ['nullable', 'integer', 'min:0', 'max:100'],
            'category' => ['required', 'in:technical,soft,language,other'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'اسم المهارة مطلوب',
            'level.required' => 'مستوى المهارة مطلوب',
            'level.in' => 'مستوى المهارة غير صحيح',
            'percentage.min' => 'النسبة المئوية يجب أن تكون 0 على الأقل',
            'percentage.max' => 'النسبة المئوية يجب ألا تتجاوز 100',
            'category.required' => 'فئة المهارة مطلوبة',
        ];
    }
}
