@extends('layouts.app')

@section('content')
<h3>All Leave Requests</h3>

<table class="table table-striped">
  <thead>
    <tr>
      <th>Employee</th>
      <th>Type</th>
      <th>Dates</th>
      <th>Reason</th>
      <th>Status</th>
      <th>Action</th>
    </tr>
  </thead>
  <tbody>
    @foreach($leaves as $leave)
    <tr>
      <td>{{ $leave->user->name }}</td>
      <td>{{ $leave->leave_type }}</td>
      <td>{{ $leave->start_date }} to {{ $leave->end_date }}</td>
      <td>{{ $leave->reason }}</td>
      <td>{{ $leave->status }}</td>
      <td>
        @if($leave->status === 'Pending')
        <form method="POST" action="{{ route('leave.approve',$leave->id) }}" style="display:inline;">
          @csrf
          <button type="submit" class="btn btn-sm btn-success">Approve</button>
        </form>
        <form method="POST" action="{{ route('leave.reject',$leave->id) }}" style="display:inline;">
          @csrf
          <input type="hidden" name="admin_remark" value="Not Approved">
          <button type="submit" class="btn btn-sm btn-danger">Reject</button>
        </form>
        @endif
      </td>
    </tr>
    @endforeach
  </tbody>
</table>
@endsection
