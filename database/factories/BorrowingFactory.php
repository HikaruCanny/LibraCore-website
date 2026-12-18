<?php

namespace Database\Factories;

use App\Enums\BorrowingStatus;
use App\Models\BookCopy;
use App\Models\Borrowing;
use App\Models\Member;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Borrowing>
 */
class BorrowingFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $issuedAt = now()->subDays(3);

        return [
            'member_id' => Member::factory(),
            'book_copy_id' => BookCopy::factory(),
            'issued_by' => User::factory()->librarian(),
            'issued_at' => $issuedAt,
            'due_at' => $issuedAt->copy()->addDays(14),
            'renewal_count' => 0,
            'status' => BorrowingStatus::Active,
        ];
    }
}
