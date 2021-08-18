<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Loan;
use App\Models\Member;
use App\Models\Reservation;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReservationWorkflowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        if (! extension_loaded('pdo_sqlite')) {
            $this->markTestSkipped('The pdo_sqlite extension is required for the default in-memory feature tests.');
        }

        parent::setUp();
    }

    public function test_reservation_can_be_fulfilled_into_a_loan(): void
    {
        $book = Book::create([
            'title' => 'Refactoring',
            'author' => 'Martin Fowler',
            'isbn' => '9780134757599',
            'category' => 'Software',
            'published_year' => 2018,
            'quantity' => 2,
            'available_copies' => 1,
        ]);

        $member = Member::create([
            'name' => 'Nida Ali',
            'email' => 'nida@example.com',
            'joined_at' => today(),
        ]);

        $reservation = Reservation::create([
            'book_id' => $book->id,
            'member_id' => $member->id,
            'reserved_at' => today(),
            'expires_at' => today()->addDays(7),
            'status' => 'pending',
        ]);

        $response = $this->patch(route('reservations.fulfill', $reservation));

        $response->assertRedirect();
        $this->assertSame(0, $book->fresh()->available_copies);
        $this->assertSame('fulfilled', $reservation->fresh()->status);
        $this->assertTrue(Loan::where('book_id', $book->id)->where('member_id', $member->id)->exists());
    }

    public function test_unavailable_book_cannot_fulfill_reservation(): void
    {
        $book = Book::create([
            'title' => 'Domain-Driven Design',
            'author' => 'Eric Evans',
            'isbn' => '9780321125217',
            'category' => 'Software',
            'published_year' => 2003,
            'quantity' => 1,
            'available_copies' => 0,
        ]);

        $member = Member::create([
            'name' => 'Hamza Khan',
            'email' => 'hamza@example.com',
            'joined_at' => today(),
        ]);

        $reservation = Reservation::create([
            'book_id' => $book->id,
            'member_id' => $member->id,
            'reserved_at' => today(),
            'expires_at' => today()->addDays(7),
            'status' => 'pending',
        ]);

        $response = $this->from(route('reservations.show', $reservation))
            ->patch(route('reservations.fulfill', $reservation));

        $response->assertSessionHasErrors('book_id');
        $this->assertSame(0, $book->fresh()->available_copies);
        $this->assertSame('pending', $reservation->fresh()->status);
        $this->assertSame(0, Loan::count());
    }
}
