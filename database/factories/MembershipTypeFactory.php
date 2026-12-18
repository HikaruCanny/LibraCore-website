<?php

namespace Database\Factories;

use App\Models\MembershipType;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<MembershipType>
 */
class MembershipTypeFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = fake()->unique()->randomElement(['Student', 'Faculty', 'Public']).' '.fake()->unique()->numerify('##');

        return [
            'name' => $name,
            'slug' => Str::slug($name),
            'borrowing_limit' => 3,
            'loan_days' => 14,
            'max_renewals' => 1,
            'fine_per_day' => 0.50,
            'max_outstanding_fine' => 10.00,
        ];
    }
}
