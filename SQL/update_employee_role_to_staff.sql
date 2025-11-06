-- ============================================
-- Migration: Update Employee Role to Staff
-- Date: October 28, 2025
-- Description: Changes all 'employee' role values to 'staff' in the account table
-- ============================================

-- Update all employee roles to staff
UPDATE account 
SET role = 'staff' 
WHERE role = 'employee';

-- Verify the update
SELECT 
    role, 
    COUNT(*) as count 
FROM account 
GROUP BY role;

-- Expected output should show:
-- staff | (count of former employees)
-- admin | (count of admins)
-- dev   | (count of developers)
