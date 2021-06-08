<?php

namespace Tests\Unit;

use App\Models\Loan;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_active_loan_past_due_date_is_overdue(): void
    {
        $loan = new Loan([
            'due_at' => now()->subDay(),
            'returned_at' => null,
        ]);

        $this->assertTrue($loan->is_overdue);
    }

    public function test_returned_loan_is_not_overdue(): void
    {
        $loan = new Loan([
            'due_at' => now()->subDay(),
            'returned_at' => now(),
        ]);

        $this->assertFalse($loan->is_overdue);
    }
}
