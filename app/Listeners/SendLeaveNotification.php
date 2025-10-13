<?php

namespace App\Listeners;

use App\Events\LeaveRequestedEvent;
use App\Events\LeaveStatusChangedEvent;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Mail;

class SendLeaveNotification implements ShouldQueue {
    public function handle($event) {
        // This is a stub. Implement Mail::to(...) with mailable classes.
        // Example:
        // Mail::to($user)->send(new \App\Mail\LeaveRequestedMail($event->leave));
    }
}
