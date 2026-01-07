<?php
declare(strict_types=1);

use Migrations\AbstractMigration;
use Cake\Utility\Security;

class AddDefaultAdminUser extends AbstractMigration
{
    public function up(): void
    {
        // First, insert the 'admin' role if it does not exist
        $this->execute("
            INSERT INTO user_roles (role_name, created_at, modified_at)
            SELECT 'admin', NOW(), NOW()
            WHERE NOT EXISTS (
                SELECT 1 FROM user_roles WHERE role_name = 'admin'
            );
        ");

        // Get the id of the admin role
        $this->execute("
            SET @admin_role_id = (SELECT id FROM user_roles WHERE role_name = 'admin' LIMIT 1);
        ");

        // Hash the password using CakePHP 5 compatible method
        $password = Security::hash('admin', 'sha256', true);

        // Insert the admin user
        $this->execute("
            INSERT INTO users (username, password, role_id, created_at, modified_at)
            SELECT 'admin', '$password', @admin_role_id, NOW(), NOW()
            WHERE NOT EXISTS (
                SELECT 1 FROM users WHERE username = 'admin'
            );
        ");
    }

    public function down(): void
    {
        // Remove the default admin user
        $this->execute("
            DELETE FROM users WHERE username = 'admin';
        ");

        // Optionally, remove the admin role
        $this->execute("
            DELETE FROM user_roles WHERE role_name = 'admin';
        ");
    }
}
