<?php

namespace Tests\Unit;

use App\Enums\DistributionStatus;
use App\Enums\RequestStatus;
use App\Models\BorrowingDetail;
use PHPUnit\Framework\TestCase;

class StatusTransitionTest extends TestCase
{
    public function test_request_status_transitions_are_enforced(): void
    {
        $this->assertTrue(RequestStatus::Draft->canTransitionTo(RequestStatus::Submitted));
        $this->assertFalse(RequestStatus::Draft->canTransitionTo(RequestStatus::Approved));
        $this->assertTrue(RequestStatus::Submitted->canTransitionTo(RequestStatus::Approved));
        $this->assertTrue(RequestStatus::Submitted->canTransitionTo(RequestStatus::Rejected));
        $this->assertFalse(RequestStatus::Approved->canTransitionTo(RequestStatus::Approved));
        $this->assertFalse(RequestStatus::Rejected->canTransitionTo(RequestStatus::Approved));
    }

    public function test_distribution_status_transitions_are_enforced(): void
    {
        $this->assertTrue(DistributionStatus::Preparing->canTransitionTo(DistributionStatus::Ready));
        $this->assertFalse(DistributionStatus::Preparing->canTransitionTo(DistributionStatus::Delivered));
        $this->assertTrue(DistributionStatus::Delivered->canTransitionTo(DistributionStatus::Received));
        $this->assertTrue(DistributionStatus::Received->isCompleted());
        $this->assertTrue(DistributionStatus::Returned->isCompleted());
        $this->assertFalse(DistributionStatus::Returned->canTransitionTo(DistributionStatus::Preparing));
    }

    public function test_borrowing_detail_calculates_outstanding_quantity(): void
    {
        $detail = new BorrowingDetail([
            'allocated_qty' => 10,
            'returned_good_qty' => 4,
            'returned_damaged_qty' => 2,
        ]);

        $this->assertSame(4, $detail->outstanding_qty);
    }
}
