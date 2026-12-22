<?php

declare(strict_types=1);

namespace Modules\SchoolManagement\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Modules\SchoolManagement\Http\Requests\Concerns\UsesOwnCampus;

class StoreExamRequest extends FormRequest
{
    use UsesOwnCampus;

    public function authorize(): bool
    {
        return $this->user()->can('school_exam.manage');
    }

    public function rules(): array
    {
        return [
            'class_id' => ['required', 'integer', $this->inOwnCampus('school_classes')],
            'name' => ['required', 'string', 'max:150'],
            'session' => ['nullable', 'string', 'max:30'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
        ];
    }

    public function attributes(): array
    {
        return [
            'class_id' => bi('Class'),
            'name' => bi('Exam Name'),
            'session' => bi('Session'),
            'start_date' => bi('Start Date'),
            'end_date' => bi('End Date'),
        ];
    }
}
