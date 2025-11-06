-- Migration: Add preset_id to document_types table
-- This allows document types to have a default preset workflow

-- Add preset_id column to document_types table
ALTER TABLE `document_types` 
ADD COLUMN `preset_id` INT(11) NULL DEFAULT NULL AFTER `name`,
ADD KEY `fk_document_types_preset` (`preset_id`),
ADD CONSTRAINT `fk_document_types_preset` 
    FOREIGN KEY (`preset_id`) 
    REFERENCES `presets` (`id`) 
    ON DELETE SET NULL 
    ON UPDATE CASCADE;

-- Add comment to explain the column
ALTER TABLE `document_types` 
MODIFY COLUMN `preset_id` INT(11) NULL DEFAULT NULL COMMENT 'Default preset workflow for this document type';
