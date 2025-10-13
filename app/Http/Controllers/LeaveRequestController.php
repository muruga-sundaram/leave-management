<?php

namespace App\Http\Controllers;

use App\Events\LeaveRequestedEvent;
use App\Models\LeaveRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LeaveRequestController extends Controller {

    // Employee: submit a leave request
    public function store(Request $request) {
        $request->validate([
            'leave_type' => 'required|string',
            'start_date' => 'required|date',
            'end_date'   => 'required|date|after_or_equal:start_date',
            'reason'     => 'nullable|string',
        ]);

        // max 30 days validation
        $start = \Carbon\Carbon::parse($request->start_date);
        $end = \Carbon\Carbon::parse($request->end_date);
        if ($start->diffInDays($end) + 1 > 30) {
            return back()->with('error','Leave cannot exceed 30 days.');
        }

        // Check overlapping for the same user
        $overlap = LeaveRequest::where('user_id', Auth::id())
            ->where(function($q) use ($request) {
                $q->whereBetween('start_date', [$request->start_date, $request->end_date])
                  ->orWhereBetween('end_date', [$request->start_date, $request->end_date]);
            })->exists();

        if ($overlap) {
            return back()->with('error', 'Leave dates overlap with existing request!');
        }

        // $leave = LeaveRequest::create([
        //     'user_id'    => Auth::id(),
        //     'leave_type' => $request->leave_type,
        //     'start_date' => $request->start_date,
        //     'end_date'   => $request->end_date,
        //     'reason'     => $request->reason,
        // ]);

        $leave = new LeaveRequest();
        $leave->user_id = Auth::id();
        $leave->leave_type = $request->leave_type;
        $leave->start_date = $request->start_date;
        $leave->end_date = $request->end_date;
        $leave->reason = $request->reason;
        $leave->status = 'Pending';
        $leave->save();

        // fire event to notify admins
        event(new LeaveRequestedEvent($leave));

        return back()->with('success', 'Leave request submitted successfully.');
    }

    // Employee: list own leaves
    public function myLeaves() {
        $leaves = LeaveRequest::where('user_id', Auth::id())->orderBy('created_at','desc')->get();
        return view('leaves.my_leaves', compact('leaves'));
    }

    // Admin: list all requests with optional filters
    public function index(Request $request) {
        $query = LeaveRequest::with('user')->orderBy('created_at','desc');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }
        if ($request->filled('from') && $request->filled('to')) {
            $query->whereBetween('start_date', [$request->from, $request->to]);
        }

        $leaves = $query->get();
        return view('leaves.index', compact('leaves'));
    }

    // Admin: approve
    public function approve($id) {
        $leave = LeaveRequest::findOrFail($id);
        $leave->update(['status' => 'Approved']);
        // you can fire event to notify user
        event(new \App\Events\LeaveStatusChangedEvent($leave));
        return back()->with('success', 'Leave approved.');
    }

    // Admin: reject
    public function reject(Request $request, $id) {
        $request->validate([
            'admin_remark' => 'required|string'
        ]);

        $leave = LeaveRequest::findOrFail($id);
        $leave->update([
            'status' => 'Rejected',
            'admin_remark' => $request->admin_remark
        ]);
        event(new \App\Events\LeaveStatusChangedEvent($leave));
        
        return back()->with('success', 'Leave rejected.');
    }
}
