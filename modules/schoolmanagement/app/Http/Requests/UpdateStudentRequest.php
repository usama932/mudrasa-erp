<?php

declare(strict_types=1);

namespace Modules\SchoolManagement\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Modules\SchoolManagement\Http\Requests\Concerns\ValidatesStudentForm;
use Modules\SchoolManagement\Models\Student;

class UpdateStudentRequest extends FormRequest
{
    use ValidatesStudentForm;

    public function authorize(): bool
    {
        return $this->user()->can('school_student.edit');
    }

    public function rules(): array
    {
        $student = Student::query()->forUser($this->user())->findOrFail($this->route('student'));

        return [
            ...$this->studentRules(),
            'admission_no' => ['required', 'string', 'max:50', Rule::unique('school_students', 'admission_no')->ignore($student->id)],
            'student_image' => [Rule::requiredIf(! $student->student_image), 'nullable', 'image', 'max:2048'],
            'email' => ['nullable', 'email', 'max:191', Rule::unique('users', 'email')->ignore($student->user_id)],
        ];
    }
}
