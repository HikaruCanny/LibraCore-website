<?php

namespace Database\Seeders;

use App\Enums\BookCopyCondition;
use App\Enums\BookCopyStatus;
use App\Enums\BorrowingStatus;
use App\Enums\EbookAccessRule;
use App\Enums\FineStatus;
use App\Enums\FineType;
use App\Enums\MemberStatus;
use App\Enums\ReservationStatus;
use App\Enums\UserRole;
use App\Models\ActivityLog;
use App\Models\Author;
use App\Models\Book;
use App\Models\BookCopy;
use App\Models\Borrowing;
use App\Models\Branch;
use App\Models\Category;
use App\Models\Ebook;
use App\Models\Fine;
use App\Models\Member;
use App\Models\MembershipType;
use App\Models\Publisher;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Database\Seeder;

class LibrarySeeder extends Seeder
{
    public function run(): void
    {
        $central = Branch::query()->create([
            'name' => 'Central Library',
            'code' => 'CEN',
            'email' => 'fiona.g@example.net',
            'phone' => '555-0100',
            'address' => '100 Library Avenue',
            'city' => 'Central City',
            'settings' => ['hold_days' => 3],
        ]);

        $west = Branch::query()->create([
            'name' => 'West Branch',
            'code' => 'WST',
            'email' => 'xavier.y@example.org',
            'phone' => '555-0101',
            'address' => '22 West Street',
            'city' => 'Central City',
            'settings' => ['hold_days' => 3],
        ]);

        $east = Branch::query()->create([
            'name' => 'East Branch',
            'code' => 'EST',
            'email' => 'david.c@example.com',
            'phone' => '555-0102',
            'address' => '8 East Road',
            'city' => 'Central City',
            'settings' => ['hold_days' => 3],
        ]);

        $student = MembershipType::query()->create([
            'name' => 'Student',
            'slug' => 'student',
            'borrowing_limit' => 3,
            'loan_days' => 14,
            'max_renewals' => 1,
            'fine_per_day' => 0.25,
            'max_outstanding_fine' => 10.00,
        ]);

        $faculty = MembershipType::query()->create([
            'name' => 'Faculty',
            'slug' => 'faculty',
            'borrowing_limit' => 8,
            'loan_days' => 30,
            'max_renewals' => 2,
            'fine_per_day' => 0.15,
            'max_outstanding_fine' => 25.00,
        ]);

        $public = MembershipType::query()->create([
            'name' => 'Public',
            'slug' => 'public',
            'borrowing_limit' => 2,
            'loan_days' => 14,
            'max_renewals' => 1,
            'fine_per_day' => 0.50,
            'max_outstanding_fine' => 15.00,
        ]);

        $superAdmin = User::query()->create([
            'name' => 'Super Admin',
            'email' => 'admin@libracore.test',
            'phone' => '555-1000',
            'role' => UserRole::SuperAdmin,
            'password' => 'password',
            'email_verified_at' => now(),
        ]);

        $branchAdmin = User::query()->create([
            'name' => 'Aaron Sharma',
            'email' => 'branch@libracore.test',
            'phone' => '555-1001',
            'role' => UserRole::BranchAdmin,
            'password' => 'password',
            'email_verified_at' => now(),
        ]);
        $branchAdmin->branches()->attach([$central->id, $west->id, $east->id]);

        $librarian = User::query()->create([
            'name' => 'Sarah Johnson',
            'email' => 'librarian@libracore.test',
            'phone' => '555-1002',
            'role' => UserRole::Librarian,
            'password' => 'password',
            'email_verified_at' => now(),
        ]);
        $librarian->branches()->attach($central->id);

        $alexUser = User::query()->create([
            'name' => 'Alex Morgan',
            'email' => 'member@libracore.test',
            'phone' => '555-2001',
            'role' => UserRole::Member,
            'password' => 'password',
            'email_verified_at' => now(),
        ]);

        $jamieUser = User::query()->create([
            'name' => 'Jamie Chen',
            'email' => 'jamie@libracore.test',
            'role' => UserRole::Member,
            'password' => 'password',
            'email_verified_at' => now(),
        ]);

        $priyaUser = User::query()->create([
            'name' => 'Priya Shah',
            'email' => 'priya@libracore.test',
            'role' => UserRole::Member,
            'password' => 'password',
            'email_verified_at' => now(),
        ]);

        $noahUser = User::query()->create([
            'name' => 'Noah Patel',
            'email' => 'noah@libracore.test',
            'role' => UserRole::Member,
            'password' => 'password',
            'email_verified_at' => now(),
        ]);

        $alex = Member::query()->create([
            'user_id' => $alexUser->id,
            'membership_type_id' => $public->id,
            'primary_branch_id' => $central->id,
            'membership_number' => 'MEM-000001',
            'phone' => '555-2001',
            'address' => '14 River Road',
            'joined_at' => now()->subYear()->toDateString(),
            'expires_at' => now()->addMonths(8)->toDateString(),
            'status' => MemberStatus::Active,
        ]);
        $alex->branches()->attach([$central->id, $west->id]);

        $jamie = Member::query()->create([
            'user_id' => $jamieUser->id,
            'membership_type_id' => $student->id,
            'primary_branch_id' => $west->id,
            'membership_number' => 'MEM-000002',
            'joined_at' => now()->subMonths(4)->toDateString(),
            'expires_at' => now()->addMonths(8)->toDateString(),
            'status' => MemberStatus::Active,
        ]);
        $jamie->branches()->attach($west->id);

        $priya = Member::query()->create([
            'user_id' => $priyaUser->id,
            'membership_type_id' => $faculty->id,
            'primary_branch_id' => $east->id,
            'membership_number' => 'MEM-000003',
            'joined_at' => now()->subMonths(10)->toDateString(),
            'expires_at' => now()->addMonths(2)->toDateString(),
            'status' => MemberStatus::Active,
        ]);
        $priya->branches()->attach($east->id);

        $noah = Member::query()->create([
            'user_id' => $noahUser->id,
            'membership_type_id' => $public->id,
            'primary_branch_id' => $central->id,
            'membership_number' => 'MEM-000004',
            'joined_at' => now()->subMonths(1)->toDateString(),
            'expires_at' => now()->addMonths(11)->toDateString(),
            'status' => MemberStatus::Active,
        ]);
        $noah->branches()->attach($central->id);

        $fiction = Category::query()->create(['name' => 'Fiction', 'slug' => 'fiction']);
        $science = Category::query()->create(['name' => 'Science Fiction', 'slug' => 'science-fiction']);
        $nonfiction = Category::query()->create(['name' => 'Non-fiction', 'slug' => 'non-fiction']);
        $selfHelp = Category::query()->create(['name' => 'Self Help', 'slug' => 'self-help']);
        $thriller = Category::query()->create(['name' => 'Thriller', 'slug' => 'thriller']);
        Category::query()->create(['name' => 'Contemporary', 'slug' => 'contemporary', 'parent_id' => $fiction->id]);

        $penguin = Publisher::query()->create(['name' => 'Viking Press']);
        $randomHouse = Publisher::query()->create(['name' => 'Random House']);
        $harper = Publisher::query()->create(['name' => 'Harper']);
        $flatiron = Publisher::query()->create(['name' => 'Flatiron Books']);

        $catalog = [
            [
                'title' => 'The Midnight Library',
                'isbn' => '978-0525559474',
                'author' => 'Matt Haig',
                'publisher' => $penguin,
                'category' => $fiction,
                'year' => 2020,
                'pages' => 304,
                'description' => 'Between life and death there is a library, and within that library, the shelves go on forever.',
            ],
            [
                'title' => 'Project Hail Mary',
                'isbn' => '978-0593135204',
                'author' => 'Andy Weir',
                'publisher' => $randomHouse,
                'category' => $science,
                'year' => 2021,
                'pages' => 496,
                'description' => 'A lone astronaut must save the earth from disaster.',
            ],
            [
                'title' => 'The Seven Husbands of Evelyn Hugo',
                'isbn' => '978-1501161933',
                'author' => 'Taylor Jenkins Reid',
                'publisher' => $harper,
                'category' => $fiction,
                'year' => 2017,
                'pages' => 400,
                'description' => 'Aging Hollywood movie icon Evelyn Hugo is finally ready to tell the truth about her glamorous and scandalous life.',
            ],
            [
                'title' => 'The Overstory',
                'isbn' => '978-0393356687',
                'author' => 'Richard Powers',
                'publisher' => $randomHouse,
                'category' => $fiction,
                'year' => 2018,
                'pages' => 512,
                'description' => 'Nine strangers are brought together by trees and the natural world.',
            ],
            [
                'title' => 'Becoming',
                'isbn' => '978-1524763138',
                'author' => 'Michelle Obama',
                'publisher' => $randomHouse,
                'category' => $nonfiction,
                'year' => 2018,
                'pages' => 448,
                'description' => 'An intimate, powerful memoir by the former First Lady of the United States.',
            ],
            [
                'title' => 'The Lincoln Highway',
                'isbn' => '978-0735222359',
                'author' => 'Amor Towles',
                'publisher' => $penguin,
                'category' => $fiction,
                'year' => 2021,
                'pages' => 592,
                'description' => 'Two friends travel across 1950s America in search of a fresh start.',
            ],
            [
                'title' => 'Think Again',
                'isbn' => '978-1984878106',
                'author' => 'Adam Grant',
                'publisher' => $penguin,
                'category' => $selfHelp,
                'year' => 2021,
                'pages' => 320,
                'description' => 'The power of knowing what you do not know.',
            ],
            [
                'title' => 'The Silent Patient',
                'isbn' => '978-1250301697',
                'author' => 'Alex Michaelides',
                'publisher' => $flatiron,
                'category' => $thriller,
                'year' => 2019,
                'pages' => 336,
                'description' => 'A famous painter shoots her husband and then never speaks another word.',
            ],
            [
                'title' => 'Atomic Habits',
                'isbn' => '978-0735211292',
                'author' => 'James Clear',
                'publisher' => $randomHouse,
                'category' => $selfHelp,
                'year' => 2018,
                'pages' => 320,
                'description' => 'Tiny changes, remarkable results.',
            ],
        ];

        $books = [];

        foreach ($catalog as $index => $item) {
            $author = Author::query()->firstOrCreate(['name' => $item['author']]);

            $book = Book::query()->create([
                'publisher_id' => $item['publisher']->id,
                'category_id' => $item['category']->id,
                'title' => $item['title'],
                'isbn' => $item['isbn'],
                'description' => $item['description'],
                'publication_year' => $item['year'],
                'language' => 'English',
                'page_count' => $item['pages'],
            ]);
            $book->authors()->attach($author->id);
            $books[] = $book;

            $branches = [$central, $west, $east];
            foreach ($branches as $copyIndex => $branch) {
                $number = str_pad((string) (($index * 3) + $copyIndex + 1), 6, '0', STR_PAD_LEFT);

                BookCopy::query()->create([
                    'book_id' => $book->id,
                    'branch_id' => $branch->id,
                    'accession_number' => 'ACC-'.$number,
                    'barcode' => 'BC'.$number,
                    'status' => BookCopyStatus::Available,
                    'condition' => BookCopyCondition::Good,
                ]);
            }
        }

        Ebook::query()->create([
            'book_id' => $books[0]->id,
            'file_path' => 'ebooks/midnight-library.pdf',
            'file_type' => 'pdf',
            'file_size' => 2_400_000,
            'access_rule' => EbookAccessRule::ReadOnline,
        ]);

        $midnightCopy = BookCopy::query()->where('barcode', 'BC000001')->firstOrFail();
        $midnightCopy->update(['status' => BookCopyStatus::Issued]);

        $activeLoan = Borrowing::query()->create([
            'member_id' => $alex->id,
            'book_copy_id' => $midnightCopy->id,
            'issued_by' => $librarian->id,
            'issued_at' => now()->subDays(5),
            'due_at' => now()->addDays(9),
            'status' => BorrowingStatus::Active,
        ]);

        $habitsCopy = BookCopy::query()->where('barcode', 'BC000025')->firstOrFail();
        $habitsCopy->update(['status' => BookCopyStatus::Issued]);

        $overdueLoan = Borrowing::query()->create([
            'member_id' => $alex->id,
            'book_copy_id' => $habitsCopy->id,
            'issued_by' => $librarian->id,
            'issued_at' => now()->subDays(20),
            'due_at' => now()->subDays(6),
            'status' => BorrowingStatus::Overdue,
        ]);

        Fine::query()->create([
            'member_id' => $alex->id,
            'borrowing_id' => $overdueLoan->id,
            'type' => FineType::Overdue,
            'amount' => 3.00,
            'paid_amount' => 0,
            'status' => FineStatus::Unpaid,
            'reason' => 'Overdue by 6 days',
            'assessed_at' => now(),
        ]);

        $silentPatient = $books[7];
        $silentCopies = BookCopy::query()->where('book_id', $silentPatient->id)->orderBy('id')->get();

        foreach ([$jamie, $priya, $noah] as $index => $borrower) {
            $copy = $silentCopies[$index];
            $copy->update(['status' => BookCopyStatus::Issued]);

            Borrowing::query()->create([
                'member_id' => $borrower->id,
                'book_copy_id' => $copy->id,
                'issued_by' => $librarian->id,
                'issued_at' => now()->subDays(4),
                'due_at' => now()->addDays(10),
                'status' => BorrowingStatus::Active,
            ]);
        }

        Reservation::query()->create([
            'member_id' => $alex->id,
            'book_id' => $silentPatient->id,
            'branch_id' => $central->id,
            'status' => ReservationStatus::Pending,
            'reserved_at' => now()->subDay(),
        ]);

        ActivityLog::query()->create([
            'user_id' => $librarian->id,
            'action' => 'borrowing.issued',
            'subject_type' => Borrowing::class,
            'subject_id' => $activeLoan->id,
            'properties' => [
                'member' => $alex->membership_number,
                'barcode' => $midnightCopy->barcode,
            ],
            'ip_address' => '127.0.0.1',
        ]);

        ActivityLog::query()->create([
            'user_id' => $superAdmin->id,
            'action' => 'library.seeded',
            'properties' => ['branches' => 3, 'books' => count($books)],
            'ip_address' => '127.0.0.1',
        ]);
    }
}
