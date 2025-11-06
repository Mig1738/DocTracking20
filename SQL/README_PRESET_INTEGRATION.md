# Document Type Preset Integration

## Overview
This feature allows document types to have a default preset workflow. When a user creates a document and selects a document type with an assigned preset, the preset workflow will automatically populate.

## Database Changes

### Migration Required
Run the following SQL migration to add the preset association to document types:

```sql
-- File: add_preset_to_document_types.sql
-- Add preset_id column to document_types table
ALTER TABLE `document_types` 
ADD COLUMN `preset_id` INT(11) NULL DEFAULT NULL AFTER `name`,
ADD KEY `fk_document_types_preset` (`preset_id`),
ADD CONSTRAINT `fk_document_types_preset` 
    FOREIGN KEY (`preset_id`) 
    REFERENCES `presets` (`id`) 
    ON DELETE SET NULL 
    ON UPDATE CASCADE;
```

**To apply the migration:**
1. Open phpMyAdmin or your MySQL client
2. Select your `document_tracking` database
3. Run the SQL from `SQL/add_preset_to_document_types.sql`

## Features Implemented

### 1. Manage Document Types Modal Enhancement
- **Location:** Admin Actions → Manage Document Types
- **New Field:** "Default Preset (Optional)" dropdown
- **Functionality:** 
  - When creating a new document type, you can select a default preset
  - When editing a document type, you can change or remove the default preset
  - The table now displays which preset is assigned to each document type

### 2. Auto-Load Preset on Document Creation
- **Location:** Create Document page
- **Functionality:**
  - When a user selects a document type that has a default preset
  - The preset dropdown automatically selects that preset
  - The workflow automatically populates with the preset's workflow steps
  - Users can still manually change or clear the preset if needed

## How to Use

### For Administrators

#### Setting Up Document Types with Presets
1. Go to **Departments** page
2. Click **Admin Actions** → **Manage Document Types**
3. When adding a new document type:
   - Enter the document type name
   - Select a default preset from the dropdown (optional)
   - Click "Add Document Type"
4. To edit existing document types:
   - Click the "Edit" button next to a document type
   - Update the name or change the default preset
   - Click "Save Changes"

### For Users

#### Creating Documents with Auto-Preset
1. Go to **Create Document** page
2. Select a **Document Type** from the dropdown
3. If the document type has a default preset:
   - The preset will automatically be selected
   - The workflow will automatically populate
   - You can still manually change or clear it if needed
4. If no default preset is assigned:
   - You can manually select a preset or build a custom workflow

## Files Modified

### Backend (PHP)
1. **SQL/add_preset_to_document_types.sql** - Database migration
2. **app/Models/DocumentTypeModel.php** - Added preset_id to allowed fields and new method
3. **app/Controllers/DocumentTypes.php** - Updated to handle preset_id in store/update
4. **app/Controllers/Documents.php** - Updated to load document types with preset info

### Frontend (Views/JavaScript)
1. **app/Views/Admin/departments/department_list.php** - Enhanced UI and JavaScript for preset selection
2. **app/Views/Staff/documents/create.php** - Added auto-load preset functionality

## Benefits

1. **Streamlined Workflow**: Users don't need to manually select presets for common document types
2. **Consistency**: Ensures documents of the same type follow the same workflow
3. **Flexibility**: Users can still override the default preset if needed
4. **Better Organization**: Clear association between document types and their typical workflows

## Testing Checklist

- [ ] Run the database migration successfully
- [ ] Create a new document type with a preset
- [ ] Edit an existing document type to add/change preset
- [ ] Create a document with a document type that has a preset (verify auto-load)
- [ ] Create a document with a document type without a preset (verify manual selection works)
- [ ] Verify preset can be manually changed after auto-load
- [ ] Verify document types table shows preset associations correctly

## Rollback

If you need to rollback this feature:

```sql
-- Remove the preset_id column and foreign key
ALTER TABLE `document_types` 
DROP FOREIGN KEY `fk_document_types_preset`;

ALTER TABLE `document_types` 
DROP COLUMN `preset_id`;
```

## Support

For issues or questions, refer to the main project documentation or contact the development team.
