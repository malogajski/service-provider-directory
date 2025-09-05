<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\ServiceProvider;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ServiceProvider>
 */
class ServiceProviderFactory extends Factory
{
    public function definition(): array
    {
        $name = $this->faker->unique()->company();

        return [
            'category_id'       => Category::inRandomOrder()->value('id') ?? Category::factory(),
            'name'              => $name,
            'short_description' => $this->faker->sentence(8),
            'logo'              => 'https://placehold.co/640x360/webp?text=' . urlencode($name),
        ];
    }

    public function acme(): static
    {
        return $this->state(function () {
            return [
                'category_id'       => Category::factory()->create()->id,
                'name'              => 'Acme Providers',
                'short_description' => 'Test Acme provider',
                'logo'              => 'https://placehold.co/640x360/webp?text=Acme+Providers',
            ];
        });
    }
}
