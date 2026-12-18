<?php

namespace Database\Factories;

use App\Enums\BookCopyCondition;
use App\Enums\BookCopyStatus;
use App\Models\Book;
use App\Models\BookCopy;
use App\Models\Branch;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<BookCopy>
 */
class BookCopyFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $number = fake()->unique()->numerify('######');

        return [
            'book_id' => Book::factory(),
            'branch_id' => Branch::factory(),
            'accession_number' => 'ACC-'.$number,
            'barcode' => 'BC'.$number,
            'status' => BookCopyStatus::Available,
            'condition' => BookCopyCondition::Good,
        ];
    }
}
