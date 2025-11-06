-- Add description column to presets table (VARCHAR 250 characters max)
ALTER TABLE `presets` 
ADD COLUMN `description` VARCHAR(250) NULL AFTER `name`;

-- Update existing presets with default description
UPDATE `presets` 
SET `description` = 'No description provided' 
WHERE `description` IS NULL OR `description` = '';
