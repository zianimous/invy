<?php
declare(strict_types=1);

use Migrations\AbstractMigration;

class AddCreatedByAndEditedByToModels extends AbstractMigration
{
    public function change(): void
    {
        $table = $this->table('product_models');

    }
}