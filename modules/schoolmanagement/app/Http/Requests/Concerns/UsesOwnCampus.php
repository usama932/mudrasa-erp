<?php

declare(strict_types=1);

namespace Modules\SchoolManagement\Http\Requests\Concerns;

use Illuminate\Validation\Rules\Exists;
use Modules\SchoolManagement\Services\SchoolScopeService;

/**
 * Only the admin chooses a campus. Campus staff always save to their own
 * campus and may only pick classes, departments, ... of that campus.
 */
trait UsesOwnCampus
{
    protected function prepareForValidation(): void
    {
        $campusId = $this->ownCampusId();

        if ($campusId !== null && $this->campusIsSent()) {
            $this->merge(['campus_id' => $campusId]);
        }

        // Staff of one department (the school clerk) always save to that department.
        $departmentId = SchoolScopeService::getUserDepartmentId($this->user());
        if ($departmentId !== null && array_key_exists('department_id', $this->rules())) {
            $this->merge(['department_id' => $departmentId]);
        }
    }

    protected function ownCampusId(): ?int
    {
        return SchoolScopeService::getUserCampusId($this->user());
    }

    /** "exists" for a campus-bound table, limited to the user's campus. */
    protected function inOwnCampus(string $table): Exists
    {
        $rule = new Exists($table, 'id');
        $campusId = $this->ownCampusId();
        $departmentId = SchoolScopeService::getUserDepartmentId($this->user());

        if ($campusId !== null) {
            $rule->where('campus_id', $campusId);
        }
        // Classes of a department-limited user must be in that department.
        if ($departmentId !== null && $table === 'school_classes') {
            $rule->where('department_id', $departmentId);
        }

        return $rule;
    }

    /** Forms with a campus field; a form without one (exam) leaves the request alone. */
    protected function campusIsSent(): bool
    {
        return array_key_exists('campus_id', $this->rules());
    }
}
