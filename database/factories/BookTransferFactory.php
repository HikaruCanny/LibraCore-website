<?php

namespace Database\Factories;

use App\Enums\BookTransferStatus;
use App\Models\BookCopy;
use App\Models\BookTransfer;
use App\Models\Branch;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<BookTransfer>
 */
class BookTransferFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'book_copy_id' => BookCopy::factory(),
            'from_branch_id' => Branch::factory(),
            'to_branch_id' => Branch::factory(),
            'requested_by' => User::factory()->librarian(),
            'status' => BookTransferStatus::Pending,
            'requested_at' => now(),
        ];
    }
}
