# Archive Database Setup Guide

## Overview
This system archives deleted records instead of permanently removing them from the database.

## Archive Tables Created

### 1. **archives** (for users)
- **Location:** Already exists from previous migration
- **Purpose:** Stores archived user data when users are "deleted"
- **File:** `app/Database/Migrations/2025-01-24-000001_CreateArchivesTable.php`

### 2. **archived_documents** (for documents) - NEW!
- **Location:** To be created
- **Purpose:** Stores archived document data when documents are "deleted"
- **File:** `app/Database/Migrations/2025-01-29-000001_CreateArchivedDocumentsTable.php`

## Setup Instructions

### Option 1: Run SQL Script Manually (RECOMMENDED)
1. Open **phpMyAdmin** (http://localhost/phpmyadmin)
2. Select your database (usually `document_tracking`)
3. Click on **SQL** tab
4. Copy and paste the content from: `SQL/create_archived_documents_table.sql`
5. Click **Go** to execute

### Option 2: Run Migration (if migration issues are fixed)
```bash
c:\xampp\php\php.exe spark migrate
```

## How the Archive System Works

### For Users (already working):
1. Admin clicks "Delete" button
2. User data is copied to `archives` table
3. User is removed from `account` table
4. System logs show: "User deleted"
5. Modal shows: "User deleted successfully"

### For Documents (NEW implementation):
1. User clicks "Delete" button on a document
2. Document data is copied to `archived_documents` table
3. Document is removed from `documents` table
4. System logs show: "Deleted document"
5. Modal shows: "Document deleted successfully"

## Files Modified

### Controllers:
- `app/Controllers/Users.php` - Archives users before deletion
- `app/Controllers/Documents.php` - Archives documents before deletion

### Models (NEW):
- `app/Models/ArchiveModel.php` - Handles user archiving
- `app/Models/ArchivedDocumentModel.php` - Handles document archiving

### Views:
- `app/Views/Admin/users_management2.php` - Shows "Delete" in modals
- `app/Views/Employee/documents/document_tracking.php` - Shows "Delete Document" in modals

## Database Schema

### archived_documents Table Structure:
```sql
- id (Primary Key)
- document_id (Original document ID)
- title
- information
- document_type
- barcode_number
- status
- current_office
- authorized_departments
- presets_id
- account_id (Creator)
- archived_by (Who deleted it)
- archived_at (When deleted)
- reason (Why deleted)
- dt_created (Original creation date)
- dt_updated (Original update date)
```

## Benefits

1. **Data Recovery:** Deleted records can be restored if needed
2. **Audit Trail:** Track who deleted what and when
3. **Compliance:** Maintain historical records
4. **User Experience:** Users see "deleted" but admins retain data

## Accessing Archived Data

You can query archived data directly:

```sql
-- View all archived documents
SELECT * FROM archived_documents ORDER BY archived_at DESC;

-- View all archived users
SELECT * FROM archives ORDER BY archived_at DESC;

-- Find specific archived document
SELECT * FROM archived_documents WHERE barcode_number = 'DOC-123';

-- Count archived documents by user
SELECT 
    a.first_name, 
    a.last_name, 
    COUNT(*) as archived_count
FROM archived_documents ad
JOIN account a ON a.id = ad.account_id
GROUP BY ad.account_id;
```

## Next Steps

After running the SQL script, test the delete functionality:
1. Try deleting a document from Document Tracking page
2. Verify the document appears in `archived_documents` table
3. Verify system logs show "Deleted document"
4. Verify the document is removed from `documents` table

## Troubleshooting

If you get migration errors:
- Use the manual SQL script instead (Option 1 above)
- Check if table already exists: `SHOW TABLES LIKE 'archived_documents';`
- If table exists, you're good to go!

## Important Notes

⚠️ **Data is NOT permanently deleted** - it's moved to archive tables
⚠️ **System logs say "deleted"** but data is preserved
⚠️ **Archive tables can grow large** - consider periodic cleanup if needed
