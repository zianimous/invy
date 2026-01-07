<?php
declare(strict_types=1);

namespace App\Command;

use Cake\Command\Command;
use Cake\Console\Arguments;
use Cake\Console\ConsoleIo;
use Cake\Datasource\ConnectionManager;

class CreateDatabaseCommand extends Command
{
    public function execute(Arguments $args, ConsoleIo $io): int
    {
        $dbName = $args->getArgument('name') ?? 'pos_db';

        // Connect to an existing database (mysql)
        $connection = ConnectionManager::get('default');

        $sql = "
            CREATE DATABASE IF NOT EXISTS `$dbName`
            CHARACTER SET utf8mb4
            COLLATE utf8mb4_unicode_ci
        ";

        try {
            $connection->getDriver()->execute($sql);
            $io->success("Database `$dbName` created successfully.");
        } catch (\Exception $e) {
            $io->error("Error: " . $e->getMessage());
            return 1; // FAILURE
        }

        return 0; // SUCCESS
    }

    protected function buildOptionParser(\Cake\Console\ConsoleOptionParser $parser): \Cake\Console\ConsoleOptionParser
    {
        return $parser->addArgument('name', [
            'help' => 'Database name to create',
            'required' => false,
        ]);
    }
}
