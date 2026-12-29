<?php

declare(strict_types=1);

namespace Modules\SchoolManagement\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\SchoolManagement\Database\Factories\StudentFactory;
use Modules\SchoolManagement\Services\SchoolScopeService;

class Student extends Model
{
    use HasFactory;
    use SoftDeletes;

    /** Enrollment statuses for students who are no longer studying here. */
    public const LEAVING_STATUSES = ['left_self', 'expelled', 'completed'];

    protected static function newFactory(): StudentFactory
    {
        return StudentFactory::new();
    }

    protected $table = 'school_students';

    protected $fillable = [
        'campus_id',
        'department_id',
        'class_id',
        'section_id',
        'user_id',
        'admission_no',
        'admission_date',
        'student_name',
        'father_name',
        'b_form_no',
        'father_cnic',
        'current_address',
        'permanent_address',
        'date_of_birth',
        'age',
        'education_level',
        'para_quantity',
        'para_detail',
        'father_profession',
        'designation',
        'monthly_fee',
        'phone_no',
        'whatsapp_no',
        'residential_status',
        'food_at_madrasa',
        'food_charges',
        'hostel_charges',
        'guardian1_name',
        'guardian1_relation',
        'guardian1_phone',
        'guardian2_name',
        'guardian2_relation',
        'guardian2_phone',
        'agreement_date',
        'student_image',
        'document_file',
        'status',
        'enrollment_status',
        'leaving_date',
        'status_remarks',
    ];

    protected function casts(): array
    {
        return [
            'admission_date' => 'date',
            'date_of_birth' => 'date',
            'agreement_date' => 'date',
            'leaving_date' => 'date',
            'monthly_fee' => 'decimal:2',
            'food_charges' => 'decimal:2',
            'hostel_charges' => 'decimal:2',
            'para_quantity' => 'decimal:1',
            'status' => 'boolean',
            'food_at_madrasa' => 'boolean',
        ];
    }

    public function isEnrolled(): bool
    {
        return $this->enrollment_status === 'enrolled';
    }

    /** Age in full years today; the saved age is used only when the date of birth is unknown. */
    public function currentAge(): ?int
    {
        $age = $this->date_of_birth ? $this->date_of_birth->age : (int) $this->age;

        return $age >= 1 ? $age : null;
    }

    /** Link to the photo; it changes with the file so browsers never show an old photo. */
    public function photoUrl(): ?string
    {
        return $this->student_image
            ? route('school.students.photo', ['student' => $this->id, 'v' => substr(md5($this->student_image), 0, 8)])
            : null;
    }

    public function campus(): BelongsTo
    {
        return $this->belongsTo(Campus::class, 'campus_id');
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class, 'department_id');
    }

    public function schoolClass(): BelongsTo
    {
        return $this->belongsTo(SchoolClass::class, 'class_id');
    }

    public function section(): BelongsTo
    {
        return $this->belongsTo(Section::class, 'section_id');
    }

    public function feeChanges(): HasMany
    {
        return $this->hasMany(StudentFeeChange::class, 'student_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function scopeActive($query)
    {
        return $query->where('status', true);
    }

    /**
     * Students the user may work with: staff of one campus only their own, and
     * staff of one department (the school clerk) only that department.
     */
    public function scopeForUser($query, User $user)
    {
        $campusId = SchoolScopeService::getUserCampusId($user);
        $departmentId = SchoolScopeService::getUserDepartmentId($user);

        return $query
            ->when($campusId !== null, fn ($q) => $q->where('campus_id', $campusId))
            ->when($departmentId !== null, fn ($q) => $q->ofDepartment($departmentId));
    }

    /**
     * Students of a department. The class decides (a student's own department
     * field is not always filled in); a student without a class goes by that field.
     */
    public function scopeOfDepartment($query, int $departmentId)
    {
        return $query->where(fn ($q) => $q
            ->whereHas('schoolClass', fn ($c) => $c->where('department_id', $departmentId))
            ->orWhere(fn ($q) => $q->whereNull('class_id')->where('department_id', $departmentId)));
    }

    public function scopeForCampus($query, int $campusId)
    {
        return $query->where('campus_id', $campusId);
    }
}
