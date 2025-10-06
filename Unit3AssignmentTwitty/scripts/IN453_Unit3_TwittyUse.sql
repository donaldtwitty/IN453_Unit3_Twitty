-- IN453 Unit 3 Assignment: Database Security Setup
-- Creates users and grants appropriate permissions for role-based access

-- Create database users
CREATE LOGIN IN453A WITH PASSWORD = 'Password123!';
CREATE LOGIN IN453B WITH PASSWORD = 'Password123!';
CREATE LOGIN IN453C WITH PASSWORD = 'Password123!';

-- Create database users from logins
USE IN453;
CREATE USER IN453A FOR LOGIN IN453A;
CREATE USER IN453B FOR LOGIN IN453B;
CREATE USER IN453C FOR LOGIN IN453C;

-- Grant permissions
-- IN453A: Can view all three tables
GRANT SELECT ON IN453A TO IN453A;
GRANT SELECT ON IN453B TO IN453A;
GRANT SELECT ON IN453C TO IN453A;

-- IN453B: Can only view IN453B table
GRANT SELECT ON IN453B TO IN453B;

-- IN453C: Can only view IN453C table
GRANT SELECT ON IN453C TO IN453C;

-- Verify permissions (optional - for testing)
-- SELECT * FROM sys.database_permissions WHERE grantee_principal_id IN (
--     USER_ID('IN453A'), USER_ID('IN453B'), USER_ID('IN453C')
-- );