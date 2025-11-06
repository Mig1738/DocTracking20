# Department Acronym Feature

## Overview
Added acronym/abbreviation field to department management system. This allows departments to have a short abbreviation displayed alongside their full name.

## Example
- **Department Name:** Information Communication Technology Office
- **Acronym:** ICTO

## Database Changes

### SQL Migration
Run the following SQL file to add the acronym column to the department table:
```
SQL/add_acronym_to_department.sql
```

This adds:
- `acronym` VARCHAR(20) NULL column after `office_name`
- Updated table comment

## Files Modified

### 1. Database Model
- **File:** `app/Models/DepartmentModel.php`
- **Change:** Added `'acronym'` to `$allowedFields` array

### 2. Controller
- **File:** `app/Controllers/Departments.php`
- **Changes:**
  - Added acronym validation rule to `store()` method: `'acronym' => 'permit_empty|max_length[20]'`
  - Added acronym validation rule to `update()` method: `'acronym' => 'permit_empty|max_length[20]'`
  - Both methods now handle acronym data in POST requests

### 3. Views

#### Department List Page
- **File:** `app/Views/Admin/departments/department_list.php`
- **Changes:**
  - Added acronym input field to "Add Department" modal
  - Display acronym badge next to department name in desktop table view
  - Display acronym badge next to department name in mobile card view

#### Department Details Page
- **File:** `app/Views/Admin/departments/department_details.php`
- **Changes:**
  - Added acronym badge to department name in page header
  - Added acronym field to Department Information section
  - Added acronym input field to "Edit Department" modal

## Features

### Input Field
- Optional text field (not required)
- Maximum 20 characters
- Placeholder text: "e.g., ICTO"
- Helper text explaining its purpose

### Display
- Shown as blue info badge next to department name
- Displayed in:
  - Department list table (desktop view)
  - Department list cards (mobile view)
  - Department details page header
  - Department information card
- If no acronym is set, displays "N/A" in information section or nothing in badges

## Usage

### Creating a Department
1. Go to Department List
2. Click "Add Department"
3. Enter department name (required)
4. Optionally enter acronym (e.g., "ICTO")
5. Click "Add Department"

### Editing a Department
1. Go to Department Details
2. Click "Actions" → "Edit Department"
3. Update department name or acronym
4. Click "Update Department"

## Technical Details

### Validation Rules
- **office_name:** Required, max 100 characters
- **acronym:** Optional (permit_empty), max 20 characters

### Database Column
```sql
`acronym` VARCHAR(20) NULL
```

### CSS Classes Used
- `badge badge-info` - Bootstrap badge styling for acronym display
- Responsive design maintained for both desktop and mobile views

## Backward Compatibility
- Feature is fully backward compatible
- Existing departments without acronyms will display normally
- No required data migration for existing records
