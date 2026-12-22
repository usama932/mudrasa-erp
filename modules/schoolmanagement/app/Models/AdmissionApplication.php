<?php

declare(strict_types=1);

namespace Modules\SchoolManagement\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\SchoolManagement\Database\Factories\AdmissionApplicationFactory;

/**
 * An admission request sent from the public website.
 */
class AdmissionApplication extends Model
{
    use HasFactory;

    public const STATUSES = ['new', 'contacted', 'admitted', 'rejected'];

    protected $table = 'school_admission_applications';

    protected $fillable = [
        'program', 'campus_id', 'student_name', 'father_name', 'date_of_birth', 'para_quantity',
        'phone', 'whatsapp', 'address', 'previous_education', 'message', 'status', 'notes', 'updated_by',
    ];

    protected static function newFactory(): AdmissionApplicationFactory
    {
        return AdmissionApplicationFactory::new();
    }

    protected function casts(): array
    {
        return ['date_of_birth' => 'date', 'para_quantity' => 'decimal:1'];
    }

    public function campus(): BelongsTo
    {
        return $this->belongsTo(Campus::class, 'campus_id');
    }
}
