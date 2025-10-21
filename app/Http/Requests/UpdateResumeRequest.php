<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateResumeRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $resume = $this->route('resume');
        return $this->user()->can('update', $resume);
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'title' => ['sometimes', 'required', 'string', 'max:255'],
            'template_id' => ['sometimes', 'required', 'exists:templates,id'],
            'job_title' => ['nullable', 'string', 'max:255'],
            'summary' => ['nullable', 'string', 'max:1000'],
            'customization' => ['nullable', 'array'],
            'customization.primary_color' => ['nullable', 'string', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'customization.secondary_color' => ['nullable', 'string', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'customization.font_family' => ['nullable', 'string'],
            'customization.font_size' => ['nullable', 'integer', 'min:10', 'max:24'],
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'title.required' => 'عنوان السيرة الذاتية مطلوب',
            'template_id.exists' => 'القالب المحدد غير موجود',
            'customization.primary_color.regex' => 'اللون الأساسي يجب أن يكون بصيغة hex صحيحة',
            'customization.font_size.min' => 'حجم الخط يجب أن يكون 10 على الأقل',
            'customization.font_size.max' => 'حجم الخط يجب ألا يتجاوز 24',
        ];
    }
}
