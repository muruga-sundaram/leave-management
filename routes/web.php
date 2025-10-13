<?php
use App\Http\Controllers\AuthController;
use App\Http\Controllers\LeaveRequestController;

// Authentication
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Employee
Route::middleware(['auth','role:Employee'])->group(function() {
    Route::get('/my-leaves', [LeaveRequestController::class, 'myLeaves'])->name('leaves.myLeaves');
    Route::post('/leave-request', [LeaveRequestController::class, 'store'])->name('leaveRequest.store');
});

// Admin
Route::middleware(['auth','role:Admin'])->group(function() {
    Route::get('/leave-requests', [LeaveRequestController::class, 'index'])->name('leaveRequests.index');
    Route::post('/leave/{id}/approve', [LeaveRequestController::class, 'approve'])->name('leave.approve');
    Route::post('/leave/{id}/reject', [LeaveRequestController::class, 'reject'])->name('leave.reject');
});
