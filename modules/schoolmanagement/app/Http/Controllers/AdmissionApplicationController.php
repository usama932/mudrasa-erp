<?php

declare(strict_types=1);

namespace Modules\SchoolManagement\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Modules\SchoolManagement\Http\Requests\Website\UpdateAdmissionApplicationRequest;
use Modules\SchoolManagement\Models\AdmissionApplication;
use Modules\SchoolManagement\Services\SchoolScopeService;
use Modules\SchoolManagement\Services\WebsiteService;

/**
 * Admission requests sent from the website. Campus staff see their own campus
 * and requests that named no campus.
 */
class AdmissionApplicationController extends SchoolManagementController
{
    public function __construct(private readonly WebsiteService $website)
    {
    }

    public function index(Request $request): Renderable
    {
        abort_unless(auth()->user()->can('school_admission.view'), 403);
        $status = in_array($request->string('status')->value(), AdmissionApplication::STATUSES, true) ? $request->string('status')->value() : null;

        $this->setBreadcrumbTitle(bi('Admission Applications'))->setBreadcrumbIcon('lucide:inbox');

        return $this->renderViewWithBreadcrumbs('schoolmanagement::pages.website.applications', [
            'applications' => $this->query()->with('campus:id,name')->when($status, fn ($q) => $q->where('status', $status))->latest()->paginate(25)->withQueryString(),
            'counts' => $this->query()->selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status'),
            'status' => $status,
            'programs' => $this->website->programs(),
        ]);
    }

    public function show(int $application): Renderable
    {
        abort_unless(auth()->user()->can('school_admission.view'), 403);
        $model = $this->query()->with('campus:id,name')->findOrFail($application);

        $this->setBreadcrumbTitle($model->student_name)->setBreadcrumbIcon('lucide:inbox')
            ->addBreadcrumbItem(bi('Admission Applications'), route('school.admissions.index'));

        return $this->renderViewWithBreadcrumbs('schoolmanagement::pages.website.application', [
            'application' => $model,
            'programs' => $this->website->programs(),
        ]);
    }

    public function update(UpdateAdmissionApplicationRequest $request, int $application): RedirectResponse
    {
        $model = $this->query()->findOrFail($application);
        $model->update($request->validated() + ['updated_by' => auth()->id()]);

        return redirect()->route('school.admissions.show', $model->id)->with('success', bi('Application updated.'));
    }

    private function query(): Builder
    {
        $campusId = SchoolScopeService::getUserCampusId(auth()->user());

        return AdmissionApplication::query()
            ->when($campusId, fn ($q) => $q->where(fn ($q) => $q->where('campus_id', $campusId)->orWhereNull('campus_id')));
    }
}
