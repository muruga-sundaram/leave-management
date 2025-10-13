<!DOCTYPE html>
<html>
<head>
    <title>Leave Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand" href="/">Leave Management</a>
    <div>
      @auth
        @if(Auth::user()->role === 'Admin')
          <a href="{{ route('leaveRequests.index') }}" class="btn btn-sm btn-light">Leave Requests</a>
        @else
          <a href="{{ route('leaves.myLeaves') }}" class="btn btn-sm btn-light">My Leaves</a>
        @endif
        <form action="{{ route('logout') }}" method="POST" style="display:inline;">
          @csrf
          <button type="submit" class="btn btn-sm btn-danger">Logout</button>
        </form>
      @else
        <a href="{{ route('login') }}" class="btn btn-sm btn-success">Login</a>
        <a href="{{ route('register') }}" class="btn btn-sm btn-primary">Register</a>
      @endauth
    </div>
  </div>
</nav>

<div class="container mt-4">
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif
    @yield('content')
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
