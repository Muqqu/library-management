<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Loan;
use App\Models\Member;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::query()->updateOrCreate([
            'email' => 'librarian@example.com',
        ], [
            'name' => 'Library Admin',
            'password' => Hash::make('password'),
        ]);

        $books = collect([
            [
                'title' => 'Clean Code',
                'author' => 'Robert C. Martin',
                'isbn' => '9780132350884',
                'category' => 'Software',
                'published_year' => 2008,
                'quantity' => 4,
                'available_copies' => 3,
                'description' => 'Practical guidance for writing maintainable software.',
            ],
            [
                'title' => 'The Pragmatic Programmer',
                'author' => 'David Thomas and Andrew Hunt',
                'isbn' => '9780135957059',
                'category' => 'Software',
                'published_year' => 2019,
                'quantity' => 3,
                'available_copies' => 2,
                'description' => 'A broad guide to effective software development habits.',
            ],
            [
                'title' => 'Introduction to Algorithms',
                'author' => 'Thomas H. Cormen',
                'isbn' => '9780262046305',
                'category' => 'Computer Science',
                'published_year' => 2022,
                'quantity' => 2,
                'available_copies' => 2,
                'description' => 'Reference text for algorithms and data structures.',
            ],
            [
                'title' => 'Design Patterns',
                'author' => 'Erich Gamma, Richard Helm, Ralph Johnson, and John Vlissides',
                'isbn' => '9780201633610',
                'category' => 'Software',
                'published_year' => 1994,
                'quantity' => 2,
                'available_copies' => 2,
                'description' => 'Reusable object-oriented design pattern catalogue.',
            ],
        ])->mapWithKeys(function (array $data) {
            $book = Book::query()->updateOrCreate(['isbn' => $data['isbn']], $data);

            return [$book->isbn => $book];
        });

        $members = collect([
            [
                'name' => 'Ayesha Khan',
                'email' => 'ayesha@example.com',
                'phone' => '0300-1111111',
                'address' => 'House 14, Main Road',
                'joined_at' => '2021-02-15',
            ],
            [
                'name' => 'Bilal Ahmed',
                'email' => 'bilal@example.com',
                'phone' => '0300-2222222',
                'address' => 'Street 6, City Center',
                'joined_at' => '2021-03-10',
            ],
            [
                'name' => 'Sara Malik',
                'email' => 'sara@example.com',
                'phone' => '0300-3333333',
                'address' => 'Block C, Model Town',
                'joined_at' => '2021-04-01',
            ],
        ])->mapWithKeys(function (array $data) {
            $member = Member::query()->updateOrCreate(['email' => $data['email']], $data);

            return [$member->email => $member];
        });

        Loan::query()->updateOrCreate([
            'book_id' => $books['9780132350884']->id,
            'member_id' => $members['ayesha@example.com']->id,
            'issued_at' => '2021-06-01',
        ], [
            'due_at' => '2021-06-15',
            'returned_at' => '2021-06-12',
            'status' => 'returned',
            'notes' => 'Returned in good condition.',
        ]);

        Loan::query()->updateOrCreate([
            'book_id' => $books['9780135957059']->id,
            'member_id' => $members['bilal@example.com']->id,
            'issued_at' => today()->subDays(7)->toDateString(),
        ], [
            'due_at' => today()->addDays(7)->toDateString(),
            'returned_at' => null,
            'status' => 'issued',
            'notes' => 'Current active loan.',
        ]);

        Reservation::query()->updateOrCreate([
            'book_id' => $books['9780201633610']->id,
            'member_id' => $members['sara@example.com']->id,
            'reserved_at' => today()->toDateString(),
        ], [
            'expires_at' => today()->addDays(7)->toDateString(),
            'fulfilled_at' => null,
            'cancelled_at' => null,
            'status' => 'pending',
            'notes' => 'Waiting for pickup.',
        ]);
    }
}
