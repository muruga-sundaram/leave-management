@extends('layouts.app')

@section('content')
<h3>My Leaves</h3>

<a href="leaveModal" class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#leaveModal">+ Request Leave</a>

<table class="table table-bordered">
  <thead>
    <tr>
      <th>Type</th>
      <th>Dates</th>
      <th>Reason</th>
      <th>Status</th>
    </tr>
  </thead>
  <tbody>
    @foreach($leaves as $leave)
    <tr>
      <td>{{ $leave->leave_type }}</td>
      <td>{{ $leave->start_date }} to {{ $leave->end_date }}</td>
      <td>{{ $leave->reason }}</td>
      <td>{{ $leave->status }}</td>
    </tr>
    @endforeach
  </tbody>
</table>

<!-- Modal for leave request -->
<div class="modal fade" id="leaveModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <form method="POST" action="{{ route('leaveRequest.store') }}">
        @csrf
        <div class="modal-header">
          <h5 class="modal-title">New Leave Request</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <label>Leave Type</label>
            <input type="text" name="leave_type" class="form-control" required>
          </div>
          <div class="mb-3">
            <label>Start Date</label>
            <input type="date" name="start_date" class="form-control" required>
          </div>
          <div class="mb-3">
            <label>End Date</label>
            <input type="date" name="end_date" class="form-control" required>
          </div>
          <div class="mb-3">
            <label>Reason</label>
            <textarea name="reason" class="form-control"></textarea>
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-success">Submit</button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection
