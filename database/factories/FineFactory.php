<?php

namespace Database\Factories;

use App\Enums\FineStatus;
use App\Enums\FineType;
use App\Models\Fine;
use App\Models\Member;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Fine>
 */
class FineFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'member_id' => Member::factory(),
            'type' => FineType::Overdue,
            'amount' => 4.50,
            'paid_amount' => 0,
            'status' => FineStatus::Unpaid,
            'reason' => 'Overdue return',
            'assessed_at' => now(),
        ];
    }
}
