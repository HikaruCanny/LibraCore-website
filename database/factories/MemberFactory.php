<?php

namespace Database\Factories;

use App\Enums\MemberStatus;
use App\Models\Branch;
use App\Models\Member;
use App\Models\MembershipType;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Member>
 */
class MemberFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'membership_type_id' => MembershipType::factory(),
            'primary_branch_id' => Branch::factory(),
            'membership_number' => 'MEM-'.fake()->unique()->numerify('######'),
            'phone' => fake()->phoneNumber(),
            'address' => fake()->address(),
            'joined_at' => now()->subMonths(2)->toDateString(),
            'expires_at' => now()->addYear()->toDateString(),
            'status' => MemberStatus::Active,
        ];
    }
}
