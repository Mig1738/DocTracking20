-- Create archived_documents table for storing deleted documents
-- Run this in phpMyAdmin or MySQL CLI

CREATE TABLE IF NOT EXISTS `archived_documents` (
    `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
    `document_id` INT(11) UNSIGNED NOT NULL COMMENT 'Original document ID before archiving',
    `title` VARCHAR(255) NOT NULL,
    `information` TEXT NULL,
    `document_type` VARCHAR(100) NOT NULL,
    `barcode_number` VARCHAR(100) NOT NULL,
    `status` VARCHAR(50) NOT NULL,
    `current_office` VARCHAR(255) NULL,
    `authorized_departments` TEXT NULL,
    `presets_id` INT(11) UNSIGNED NULL,
    `account_id` INT(11) UNSIGNED NOT NULL COMMENT 'User who created the document',
    `archived_by` INT(11) UNSIGNED NOT NULL COMMENT 'User who archived/deleted the document',
    `archived_at` DATETIME NOT NULL COMMENT 'When the document was archived',
    `reason` TEXT NULL COMMENT 'Reason for archiving',
    `dt_created` DATETIME NULL COMMENT 'Original creation date',
    `dt_updated` DATETIME NULL COMMENT 'Original last update date',
    PRIMARY KEY (`id`),
    KEY `document_id` (`document_id`),
    KEY `archived_by` (`archived_by`),
    KEY `account_id` (`account_id`),
    KEY `barcode_number` (`barcode_number`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
