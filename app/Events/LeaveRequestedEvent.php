<?php

namespace App\Events;

use App\Models\LeaveRequest;
use Illuminate\Queue\SerializesModels;

class LeaveRequestedEvent {
    use SerializesModels;

    public $leave;

    public function __construct(LeaveRequest $leave) {
        $this->leave = $leave;
    }
}
