# Preset Description Feature

## Overview
Added a required description field to the custom preset creation and editing functionality. The description is displayed in the presets DataTable and mobile card view.

## Database Changes

### Migration Required
Run the following SQL file to add the description column to the presets table:
```
SQL/add_description_to_presets.sql
```

This will:
- Add a `description` TEXT column to the `presets` table
- Update existing presets with a default description

### SQL Command
```sql
ALTER TABLE `presets` 
ADD COLUMN `description` TEXT NULL AFTER `name`;

UPDATE `presets` 
SET `description` = 'No description provided' 
WHERE `description` IS NULL OR `description` = '';
```

## Files Modified

### View Files
- **app/Views/Admin/presets/presets_list.php**
  - Added description field to Create Custom Preset modal (required)
  - Added description field to Edit Preset modal (required)
  - Added description column to DataTable
  - Updated mobile card view to display description
  - Updated JavaScript to handle description in form submissions
  - Updated AJAX handlers to populate description when editing

### Model Files
- **app/Models/PresetModel.php**
  - Added `description` to `$allowedFields` array

### Controller Files
- **app/Controllers/Departments.php**
  - Updated `createPreset()` method:
    - Added validation rule for `preset_description` (required)
    - Retrieve description from POST data
    - Include description when creating preset
  - Updated `updatePreset()` method:
    - Retrieve description from POST data
    - Include description when updating preset
    - Added validation check for description

## Features

### Create Preset Modal
- Preset Name (required)
- **Description (required)** - New field with textarea input
- Office Signatories (required)

### Edit Preset Modal
- Preset Name (required)
- **Description (required)** - New field with textarea input
- Office Signatories (required)

### DataTable Display
- Preset Name column
- **Description column** - Shows description or "No description" if empty
- Actions column

### Mobile View
- Preset card displays name as title
- **Description shown below title** in muted text

## Validation
- Description field is required on both create and edit forms
- HTML5 `required` attribute on textarea
- Backend validation in controller methods
- User-friendly error messages if validation fails

## Usage

1. **Run the SQL migration** to add the description column
2. Navigate to the Presets management page
3. Click "Create Preset" button
4. Fill in:
   - Preset Name
   - **Description** (required)
   - Select departments in workflow order
5. Click "Create Preset"

The description will be displayed in the presets table and can be edited later.
