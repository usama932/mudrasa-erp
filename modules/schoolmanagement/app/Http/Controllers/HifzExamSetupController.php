<?php

declare(strict_types=1);

namespace Modules\SchoolManagement\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\JsonResponse;
use Modules\SchoolManagement\Http\Requests\SaveHifzExamSetupRequest;
use Modules\SchoolManagement\Models\Student;
use Modules\SchoolManagement\Services\HifzExamSetupService;

/**
 * One screen for categories, subjects, totals and questions.
 */
class HifzExamSetupController extends SchoolManagementController
{
    public function __construct(private readonly HifzExamSetupService $setup)
    {
    }

    public function edit(): Renderable
    {
        abort_unless(auth()->user()->can('school_exam.manage'), 403);

        $this->setBreadcrumbTitle(bi('Hifz Exam Setup'))
            ->setBreadcrumbIcon('lucide:sliders-horizontal')
            ->addBreadcrumbItem(bi('Hifz Exams'), route('school.hifz-exams.index'));

        return $this->renderViewWithBreadcrumbs('schoolmanagement::pages.hifz-exams.setup', [
            'structure' => $this->setup->current(),
            // Paras of every enrolled student (of the own campus for campus staff), to count each category live.
            'students' => Student::query()
                ->forUser(auth()->user())
                ->where('enrollment_status', 'enrolled')
                ->with('campus:id,name')
                ->get(['id', 'campus_id', 'para_quantity'])
                ->map(fn (Student $s) => [
                    'paras' => $s->para_quantity === null ? null : (float) $s->para_quantity,
                    'campus' => $s->campus?->name,
                ])
                ->values(),
        ]);
    }

    public function update(SaveHifzExamSetupRequest $request): JsonResponse
    {
        $this->setup->save($request->validated());

        return response()->json(['success' => true, 'structure' => $this->setup->current()]);
    }
}
