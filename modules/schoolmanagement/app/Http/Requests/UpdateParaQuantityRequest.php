<?php

declare(strict_types=1);

namespace Modules\SchoolManagement\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateParaQuantityRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('school_student.edit');
    }

    public function rules(): array
    {
        return [
            'para_quantity' => ['required', 'numeric', 'min:0', 'max:30'],
            'para_detail' => ['nullable', 'string', 'max:100'],
        ];
    }

    public function attributes(): array
    {
        return [
            'para_quantity' => bi('Para Quantity'),
            'para_detail' => bi('Para Detail'),
        ];
    }
}
