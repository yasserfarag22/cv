<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreResumeRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->canCreateResume();
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'template_id' => ['required', 'exists:templates,id'],
            'job_title' => ['nullable', 'string', 'max:255'],
            'summary' => ['nullable', 'string', 'max:1000'],
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'title.required' => 'عنوان السيرة الذاتية مطلوب',
            'title.max' => 'عنوان السيرة الذاتية يجب ألا يتجاوز 255 حرف',
            'template_id.required' => 'يجب اختيار قالب',
            'template_id.exists' => 'القالب المحدد غير موجود',
            'job_title.max' => 'المسمى الوظيفي يجب ألا يتجاوز 255 حرف',
            'summary.max' => 'النبذة التعريفية يجب ألا تتجاوز 1000 حرف',
        ];
    }

    /**
     * Handle a failed authorization attempt.
     */
    protected function failedAuthorization()
    {
        abort(403, 'لقد وصلت للحد الأقصى من السير الذاتية. قم بترقية اشتراكك لإنشاء المزيد.');
    }
}
