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
