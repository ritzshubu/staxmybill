<?php

namespace App\Services;

use Illuminate\Database\Connection;

class DatabaseSqlExporter
{
    /**
     * Export current database connection as a .sql dump file.
     */
    public function export(Connection $connection, string $outputPath, int $chunkSize = 500): void
    {
        $pdo = $connection->getPdo();
        $database = (string) $connection->getDatabaseName();

        $dir = dirname($outputPath);
        if (!is_dir($dir) && !@mkdir($dir, 0755, true) && !is_dir($dir)) {
            throw new \RuntimeException('Unable to create backup directory: ' . $dir);
        }

        $handle = @fopen($outputPath, 'wb');
        if ($handle === false) {
            throw new \RuntimeException('Unable to open backup file for writing: ' . $outputPath);
        }

        try {
            $this->writeLine($handle, '-- StaxMyBills SQL Export');
            $this->writeLine($handle, '-- Generated at: ' . date('Y-m-d H:i:s'));
            $this->writeLine($handle, '-- Database: `' . str_replace('`', '``', $database) . '`');
            $this->writeLine($handle, 'SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";');
            $this->writeLine($handle, 'SET AUTOCOMMIT = 0;');
            $this->writeLine($handle, 'START TRANSACTION;');
            $this->writeLine($handle, 'SET time_zone = "+00:00";');
            $this->writeLine($handle, 'SET FOREIGN_KEY_CHECKS=0;');
            $this->writeLine($handle);

            $tables = $connection->select('SHOW FULL TABLES WHERE Table_type = "BASE TABLE"');
            foreach ($tables as $row) {
                $values = array_values((array) $row);
                if (!isset($values[0])) {
                    continue;
                }

                $tableName = (string) $values[0];
                $quotedTable = '`' . str_replace('`', '``', $tableName) . '`';

                $this->writeLine($handle, '--');
                $this->writeLine($handle, '-- Table structure for table ' . $quotedTable);
                $this->writeLine($handle, '--');
                $this->writeLine($handle, 'DROP TABLE IF EXISTS ' . $quotedTable . ';');

                $createRows = $connection->select('SHOW CREATE TABLE ' . $quotedTable);
                if (empty($createRows)) {
                    throw new \RuntimeException('Unable to read CREATE TABLE for ' . $tableName);
                }

                $createValues = array_values((array) $createRows[0]);
                if (!isset($createValues[1])) {
                    throw new \RuntimeException('CREATE TABLE SQL not found for ' . $tableName);
                }

                $this->writeLine($handle, (string) $createValues[1] . ';');
                $this->writeLine($handle);

                $this->writeLine($handle, '--');
                $this->writeLine($handle, '-- Dumping data for table ' . $quotedTable);
                $this->writeLine($handle, '--');

                $columns = $connection->select('SHOW COLUMNS FROM ' . $quotedTable);
                if (empty($columns)) {
                    $this->writeLine($handle);
                    continue;
                }

                $columnNames = [];
                foreach ($columns as $column) {
                    $columnArray = (array) $column;
                    if (isset($columnArray['Field'])) {
                        $columnNames[] = (string) $columnArray['Field'];
                        continue;
                    }

                    $columnValues = array_values($columnArray);
                    if (isset($columnValues[0])) {
                        $columnNames[] = (string) $columnValues[0];
                    }
                }

                if (empty($columnNames)) {
                    $this->writeLine($handle);
                    continue;
                }

                $quotedColumns = array_map(static fn (string $column): string => '`' . str_replace('`', '``', $column) . '`', $columnNames);
                $columnSql = implode(', ', $quotedColumns);

                $offset = 0;
                while (true) {
                    $rows = $connection->table($tableName)->offset($offset)->limit($chunkSize)->get();
                    if ($rows->isEmpty()) {
                        break;
                    }

                    $valueRows = [];
                    foreach ($rows as $row) {
                        $rowArray = (array) $row;
                        $valuesSql = [];
                        foreach ($columnNames as $columnName) {
                            $valuesSql[] = $this->toSqlValue($pdo, $rowArray[$columnName] ?? null);
                        }
                        $valueRows[] = '(' . implode(', ', $valuesSql) . ')';
                    }

                    $insertSql = 'INSERT INTO ' . $quotedTable . ' (' . $columnSql . ') VALUES ' . implode(",\n", $valueRows) . ';';
                    $this->writeLine($handle, $insertSql);

                    $offset += $chunkSize;
                }

                $this->writeLine($handle);
            }

            $this->writeLine($handle, 'SET FOREIGN_KEY_CHECKS=1;');
            $this->writeLine($handle, 'COMMIT;');
        } finally {
            @fclose($handle);
        }
    }

    private function toSqlValue(\PDO $pdo, mixed $value): string
    {
        if ($value === null) {
            return 'NULL';
        }

        if (is_bool($value)) {
            return $value ? '1' : '0';
        }

        if (is_int($value) || is_float($value)) {
            return (string) $value;
        }

        if (is_resource($value)) {
            $value = stream_get_contents($value);
        }

        return $pdo->quote((string) $value);
    }

    private function writeLine($handle, string $line = ''): void
    {
        if (@fwrite($handle, $line . PHP_EOL) === false) {
            throw new \RuntimeException('Failed writing backup file.');
        }
    }
}
