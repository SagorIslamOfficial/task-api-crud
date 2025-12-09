# Backend API Documentation

## Quick Start

**Base URL**: `http://localhost:8000/api`

All protected endpoints require: `Authorization: Bearer {token}`

---

## Authentication

### Register

```http
POST /auth/register
Content-Type: application/json

{
  "name": "John Doe",
  "email": "john@example.com",
  "password": "password123",
  "password_confirmation": "password123"
}
```

**Response**: `{ "user": {...}, "token": "..." }`

### Login

```http
POST /auth/login
Content-Type: application/json

{
  "email": "john@example.com",
  "password": "password123"
}
```

**Response**: `{ "user": {...}, "token": "..." }`

### Logout

```http
POST /auth/logout
Authorization: Bearer {token}
```

---

## Tasks (CRUD)

### List Tasks

```http
GET /tasks
Authorization: Bearer {token}
```

**Response**:

```json
{
    "tasks": [
        {
            "id": 1,
            "title": "Task title",
            "description": "Description",
            "status": "pending",
            "priority": "medium",
            "due_date": "2024-12-25",
            "is_completed": false
        }
    ]
}
```

### Create Task

```http
POST /tasks
Authorization: Bearer {token}
Content-Type: application/json

{
  "title": "New task",
  "description": "Description",
  "status": "pending",
  "priority": "medium",
  "due_date": "2024-12-25"
}
```

**Status**: 201 Created

### Get Task

```http
GET /tasks/{id}
Authorization: Bearer {token}
```

### Update Task

```http
PUT /tasks/{id}
Authorization: Bearer {token}
Content-Type: application/json

{
  "title": "Updated title",
  "status": "in_progress"
}
```

### Delete Task

```http
DELETE /tasks/{id}
Authorization: Bearer {token}
```

---

## Validation Rules

**Task Title**: required, max 255 characters
**Status**: pending | in_progress | completed
**Priority**: low | medium | high
**Due Date**: optional, must be future date

---

## Error Responses

### 401 Unauthorized

```json
{
    "message": "Unauthenticated."
}
```

### 422 Validation Error

```json
{
    "message": "The given data was invalid.",
    "errors": {
        "title": ["The title field is required."]
    }
}
```

### 404 Not Found

```json
{
    "message": "Task not found"
}
```
