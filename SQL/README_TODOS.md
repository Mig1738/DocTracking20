# Todo List Database Setup

## Overview
This document explains the database setup for the user-specific todo list feature.

## Database Structure

The `todos` table has been added to store user-specific todo items with the following structure:

### Table: `todos`
- **id** (int, PRIMARY KEY, AUTO_INCREMENT) - Unique identifier for each todo
- **user_id** (int, FOREIGN KEY) - References account.id, identifies the owner of the todo
- **text** (text) - The todo item description
- **completed** (tinyint) - Status flag (0 = not completed, 1 = completed)
- **created_at** (timestamp) - When the todo was created
- **updated_at** (timestamp) - When the todo was last updated

### Indexes
- Primary key on `id`
- Index on `user_id` for efficient user-specific queries
- Index on `completed` for filtering by status

### Foreign Key Constraints
- `user_id` references `account(id)` with CASCADE on DELETE and UPDATE
  - This ensures that when a user is deleted, all their todos are automatically deleted

## Installation Instructions

### Option 1: Import the standalone SQL file
```sql
-- Run this in your MySQL database
SOURCE c:/xampp/htdocs/document_tracking/SQL/todos_table.sql;
```

### Option 2: Use the updated main SQL file
The `todos` table has been added to `document_tracking-6.sql`. If you're setting up a fresh database, simply import the entire file:
```sql
SOURCE c:/xampp/htdocs/document_tracking/SQL/document_tracking-6.sql;
```

### Option 3: Manual creation via phpMyAdmin
1. Open phpMyAdmin
2. Select your `document_tracking` database
3. Go to SQL tab
4. Copy and paste the contents of `todos_table.sql`
5. Click "Go" to execute

## Security Features

### User Isolation
The todo list implementation ensures complete user isolation:

1. **Database Level**: Each todo has a `user_id` foreign key that links it to a specific user
2. **Model Level**: The `TodoModel` methods always filter by `user_id`
3. **Controller Level**: The `Dashboard` controller retrieves the user ID from the session and passes it to all todo operations

### Key Security Points
- Users can only see their own todos (filtered by `user_id` in queries)
- Users can only modify/delete their own todos (verified in `toggleTodo` and `deleteTodo` methods)
- All operations require authentication (session check in controller)
- Foreign key constraint ensures data integrity

## API Endpoints

The following endpoints are available in the Dashboard controller:

- **GET** `/dashboard/getTodos` - Retrieve all todos for the logged-in user
- **POST** `/dashboard/addTodo` - Create a new todo (requires `text` parameter)
- **POST** `/dashboard/toggleTodo/{id}` - Toggle completion status of a todo
- **DELETE** `/dashboard/deleteTodo/{id}` - Delete a todo

## Testing

To verify the setup:

1. Log in as User A and create some todos
2. Log in as User B and create different todos
3. Verify that User A cannot see User B's todos and vice versa
4. Test the toggle and delete functionality
5. Try to manually access another user's todo (should fail due to user_id check)

## Code Changes Made

1. **Dashboard.php** - Added `$todoModel` property and initialization in constructor
2. **document_tracking-6.sql** - Added complete todos table definition with indexes and constraints
3. **todos_table.sql** - Created standalone SQL file for easy deployment

## Notes

- The `TodoModel` already existed and is properly configured
- All todo operations include user verification to prevent unauthorized access
- The foreign key constraint ensures referential integrity
- Timestamps are automatically managed by the database
