<?php

namespace App\Events;

use App\Models\LeaveRequest;
use Illuminate\Queue\SerializesModels;

class LeaveStatusChangedEvent {
    use SerializesModels;

    public $leave;

    public function __construct(LeaveRequest $leave) {
        $this->leave = $leave;
    }
}
