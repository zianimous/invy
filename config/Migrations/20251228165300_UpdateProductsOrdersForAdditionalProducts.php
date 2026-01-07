<?php
declare(strict_types=1);

use Migrations\AbstractMigration;

class UpdateProductsOrdersForAdditionalProducts extends AbstractMigration
{
    public function up(): void
    {
        // Make product_id nullable
        $this->execute("
            ALTER TABLE products_orders
            MODIFY product_id INT NULL
        ");

        // Add product_name column
        $this->execute("
            ALTER TABLE products_orders
            ADD product_name VARCHAR(255) NULL AFTER product_id
        ");
    }

    public function down(): void
    {
        // Remove product_name column
        $this->execute("
            ALTER TABLE products_orders
            DROP COLUMN product_name
        ");

        // Make product_id NOT NULL again
        $this->execute("
            ALTER TABLE products_orders
            MODIFY product_id INT NOT NULL
        ");
    }
}
