<?php

declare(strict_types=1);

namespace Modules\SchoolManagement\Http\Requests\Website;

use Illuminate\Foundation\Http\FormRequest;

class SaveWebsitePostRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('school_website.manage');
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:191'],
            'body' => ['required', 'string', 'max:20000'],
            'published_on' => ['required', 'date'],
            'is_published' => ['nullable', 'boolean'],
            'image' => ['nullable', 'image', 'max:4096'],
            'remove_image' => ['nullable', 'boolean'],
        ];
    }

    public function attributes(): array
    {
        return [
            'title' => bi('Title'),
            'body' => bi('Details'),
            'published_on' => bi('Date'),
            'image' => bi('Image'),
        ];
    }
}
