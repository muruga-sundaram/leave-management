# API Documentation - Leave Management

## Endpoints

### Create Leave (Employee)
- Method: POST
- URL: /leave-request
- Auth: Employee (auth + role)
- Body:
  - leave_type (string) required
  - start_date (date) required (YYYY-MM-DD)
  - end_date (date) required (YYYY-MM-DD)
  - reason (string) optional
- Response: redirect back with success / error

### My Leaves (Employee)
- Method: GET
- URL: /my-leaves
- Auth: Employee

### Admin: List Leaves
- Method: GET
- URL: /leave-requests
- Auth: Admin
- Query Params (optional): status, user_id, from, to

### Admin: Approve
- Method: POST
- URL: /leave/{id}/approve
- Auth: Admin

### Admin: Reject
- Method: POST
- URL: /leave/{id}/reject
- Body: admin_remark (string) required
