# Task and Subtask Relationship Diagram

## Entity Relationship Diagram

```mermaid
erDiagram
    TASKS ||--o{ SUBTASKS : contains
    TASKS {
        bigint id PK
        string title
        text description
        string status
        date due_date
    }
    SUBTASKS {
        bigint id PK
        bigint task_id FK
        string title
        text description
        string status
    }
```

## Relationship Explanation

- One Task can have multiple Subtasks.
- Each Subtask belongs to one Task.
- tasks.id is the primary key.
- subtasks.task_id is the foreign key.
- Deleting a Task automatically deletes its Subtasks.

## Laravel Eloquent Relationships

- Task model: hasMany(Subtask::class)
- Subtask model: belongsTo(Task::class)
