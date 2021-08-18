<?php

namespace Tests\Unit;

use App\Models\Reservation;
use Tests\TestCase;

class ReservationTest extends TestCase
{
    public function test_pending_reservation_before_expiry_is_active(): void
    {
        $reservation = new Reservation([
            'status' => 'pending',
            'reserved_at' => today(),
            'expires_at' => today()->addDay(),
        ]);

        $this->assertSame('pending', $reservation->display_status);
        $this->assertTrue($reservation->is_active);
    }

    public function test_pending_reservation_after_expiry_is_reported_as_expired(): void
    {
        $reservation = new Reservation([
            'status' => 'pending',
            'reserved_at' => today()->subDays(10),
            'expires_at' => today()->subDay(),
        ]);

        $this->assertSame('expired', $reservation->display_status);
        $this->assertFalse($reservation->is_active);
    }
}
