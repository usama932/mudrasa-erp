<?php

declare(strict_types=1);

namespace Modules\SchoolManagement\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\SchoolManagement\Models\WebsitePhoto;

class WebsitePhotoFactory extends Factory
{
    protected $model = WebsitePhoto::class;

    public function definition(): array
    {
        return [
            'title' => $this->faker->words(3, true),
            'image' => 'school/website/photos/' . $this->faker->uuid() . '.jpg',
            'sort_order' => 0,
        ];
    }
}
