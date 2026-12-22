<?php

declare(strict_types=1);

namespace Modules\SchoolManagement\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\SchoolManagement\Models\AdmissionApplication;

class AdmissionApplicationFactory extends Factory
{
    protected $model = AdmissionApplication::class;

    public function definition(): array
    {
        return [
            'program' => $this->faker->randomElement(['hifz', 'gardan', 'tarjuma']),
            'student_name' => $this->faker->name(),
            'father_name' => $this->faker->name('male'),
            'phone' => '0300' . $this->faker->numerify('#######'),
            'status' => 'new',
        ];
    }
}
