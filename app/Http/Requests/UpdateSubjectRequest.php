<?php

namespace App\Http\Requests;

use App\Models\Subject;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateSubjectRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $subjectId = $this->route('subject')?->id;

        return [
            'name' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:50', Rule::unique('subjects', 'code')->ignore($subjectId)],
            'school_class_id' => ['nullable', 'exists:school_classes,id'],
            'teacher_id' => ['nullable', 'exists:teachers,id'],
            'period' => ['required', Rule::in(array_keys(Subject::PERIODS))],
            'is_active' => ['nullable', 'boolean'],
        ];
    }
}
