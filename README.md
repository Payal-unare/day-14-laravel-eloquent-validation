# Day 14 - Laravel Eloquent and Validation

## Project Overview

This project demonstrates Laravel Eloquent ORM, model relationships, Form Request validation, REST API development, database factories, seeders, pagination, and automated feature testing.

## Technologies Used

- PHP 8.5
- Laravel 13
- SQLite
- Composer
- Laravel Sanctum
- PHPUnit

## Learning Objectives

- Understand Eloquent models and relationships.
- Implement one-to-many relationships.
- Validate incoming API data using Form Requests.
- Generate sample records using factories and seeders.
- Implement API pagination.
- Write automated feature tests.

## Database Relationship

The project implements a one-to-many relationship:

- One Task can have multiple Subtasks.
- Each Subtask belongs to one Task.
- `tasks.id` is the primary key.
- `subtasks.task_id` is the foreign key.
- Deleting a Task automatically deletes its associated Subtasks.

See [Relationship Diagram](docs/relationship-diagram.md).

## API Endpoints

| Method | Endpoint | Description |
|---|---|---|
| GET | `/api/subtasks` | List subtasks with pagination |
| POST | `/api/subtasks` | Create a subtask |
| GET | `/api/subtasks/{subtask}` | View a subtask |
| PUT/PATCH | `/api/subtasks/{subtask}` | Update a subtask |
| DELETE | `/api/subtasks/{subtask}` | Delete a subtask |

## Validation Rules

- `task_id`: Required and must exist in the tasks table.
- `title`: Required string, minimum 3 and maximum 255 characters.
- `description`: Optional string, maximum 1000 characters.
- `status`: Required; allowed values are `pending`, `in_progress`, and `completed`.

Invalid requests return HTTP 422 with field-specific validation errors.

## Installation and Setup

1. Install dependencies:

```bash
composer install
```

2. Create the environment file:

```bash
copy .env.example .env
```

3. Generate the application key:

```bash
php artisan key:generate
```

4. Configure SQLite in `.env` and ensure `database/database.sqlite` exists.

5. Run migrations:

```bash
php artisan migrate
```

6. Seed sample tasks:

```bash
php artisan db:seed
```

7. Start the development server:

```bash
php artisan serve
```

## Automated Testing

Run the Subtask API feature tests:

```bash
php artisan test --filter=SubtaskApiTest
```

### Verified Test Results

- Subtask creation succeeds.
- Invalid data returns validation errors.
- A subtask belongs to its parent task.

**Result: 3 tests passed, 9 assertions passed.**

## Documentation

- [Relationship Diagram](docs/relationship-diagram.md)
- [API Response Samples](docs/api-response-samples.md)

## Project Status

Core implementation, API validation, factories, seeders, pagination, and three automated feature tests have been completed.

## Internship Assignment

Day 14 - Laravel Eloquent and Validation