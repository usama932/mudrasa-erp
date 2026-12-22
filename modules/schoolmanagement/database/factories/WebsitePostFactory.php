<?php

declare(strict_types=1);

namespace Modules\SchoolManagement\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\SchoolManagement\Models\WebsitePost;

class WebsitePostFactory extends Factory
{
    protected $model = WebsitePost::class;

    public function definition(): array
    {
        return [
            'title' => $this->faker->sentence(4),
            'body' => $this->faker->paragraphs(2, true),
            'image' => null,
            'is_published' => true,
            'published_on' => now()->toDateString(),
        ];
    }

    public function draft(): static
    {
        return $this->state(['is_published' => false]);
    }
}
