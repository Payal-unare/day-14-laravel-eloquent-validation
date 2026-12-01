# API Response Samples

## Base URL
http://127.0.0.1:8001/api

## 1. GET All Subtasks
Endpoint: GET /subtasks
Expected status: 200 OK

Returns a paginated list of subtasks, including their parent task.

## 2. Create a Subtask
Endpoint: POST /subtasks
Content-Type: application/json
Expected status: 201 Created

Request body:
```json
{
  "task_id": 2,
  "title": "Create Database Schema",
  "description": "Design and implement database tables",
  "status": "pending"
}
```

Response message: Subtask created successfully!

## 3. Validation Failure
Endpoint: POST /subtasks
Expected status: 422 Unprocessable Content

Invalid request:
```json
{
  "task_id": 999,
  "title": "",
  "description": "Testing invalid data",
  "status": "invalid"
}
```

Validation errors:
- task_id: The selected task does not exist.
- title: Subtask title is required.
- status: Please select a valid status.

## Pagination
Subtask listing uses Laravel pagination with 5 records per page.
