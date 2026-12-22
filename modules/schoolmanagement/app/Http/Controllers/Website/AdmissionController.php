<?php

declare(strict_types=1);

namespace Modules\SchoolManagement\Http\Controllers\Website;

use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Modules\SchoolManagement\Http\Controllers\SchoolManagementController;
use Modules\SchoolManagement\Http\Requests\Website\StoreAdmissionApplicationRequest;
use Modules\SchoolManagement\Services\WebsiteService;

/**
 * Online admission form on the public website.
 */
class AdmissionController extends SchoolManagementController
{
    public function __construct(private readonly WebsiteService $website)
    {
    }

    public function create(): View
    {
        return view('schoolmanagement::website.admission', [
            'programs' => $this->website->programs(),
            'campuses' => $this->website->campusOptions(),
            'open' => $this->website->admissionsOpen(),
        ]);
    }

    public function store(StoreAdmissionApplicationRequest $request): RedirectResponse
    {
        abort_unless($this->website->admissionsOpen(), 403);

        $application = $this->website->apply($request->safe()->except('website'));

        return redirect()->route('website.admission')
            ->with('applied', $application->id)
            ->with('applied_name', $application->student_name);
    }
}
