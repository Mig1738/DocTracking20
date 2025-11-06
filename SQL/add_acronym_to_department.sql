-- Add acronym field to department table
-- This field will store the acronym/abbreviation of the department name
-- Example: Information Communication Technology Office -> ICTO

ALTER TABLE `department` 
ADD COLUMN `acronym` VARCHAR(20) NULL AFTER `office_name`;

-- Update comment on table
ALTER TABLE `department` 
COMMENT = 'Stores department/office information including acronyms';
