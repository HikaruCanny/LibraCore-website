<?php

namespace Database\Factories;

use App\Enums\EbookAccessRule;
use App\Models\Book;
use App\Models\Ebook;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Ebook>
 */
class EbookFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'book_id' => Book::factory(),
            'file_path' => 'ebooks/'.fake()->uuid().'.pdf',
            'file_type' => 'pdf',
            'file_size' => fake()->numberBetween(200_000, 8_000_000),
            'access_rule' => EbookAccessRule::ReadOnline,
        ];
    }
}
