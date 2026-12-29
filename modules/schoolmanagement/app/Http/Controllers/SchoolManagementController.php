<?php

declare(strict_types=1);

namespace Modules\SchoolManagement\Http\Controllers;

use App\Http\Controllers\Controller;
use Modules\SchoolManagement\Services\SchoolScopeService;

class SchoolManagementController extends Controller
{
    /** Campus of a campus staff member; null for the admin, who sees every campus. */
    protected function ownCampusId(): ?int
    {
        return SchoolScopeService::getUserCampusId(auth()->user());
    }

    /** Department of staff limited to one department (the school clerk); null for everyone else. */
    protected function ownDepartmentId(): ?int
    {
        return SchoolScopeService::getUserDepartmentId(auth()->user());
    }

    /** A student outside the user's campus or department is "not found". */
    protected function ensureVisibleStudent(int $id): void
    {
        abort_unless(\Modules\SchoolManagement\Models\Student::query()->forUser(auth()->user())->whereKey($id)->exists(), 404);
    }

    /**
     * Campus staff may open only records of their own campus: others are "not found".
     *
     * @param  class-string<\Illuminate\Database\Eloquent\Model>  $model
     */
    protected function ensureOwnCampus(string $model, int $id, string $column = 'campus_id'): void
    {
        $campusId = $this->ownCampusId();

        if ($campusId !== null) {
            abort_unless($model::query()->whereKey($id)->where($column, $campusId)->exists(), 404);
        }
    }
}
