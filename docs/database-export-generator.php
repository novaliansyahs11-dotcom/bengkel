<?php

$sqliteFile = __DIR__ . '/../database/database.sqlite';
$outputFile = __DIR__ . '/database/TiDB-full-database.sql';

if (! file_exists($sqliteFile)) {
    fwrite(STDERR, "Database SQLite tidak ditemukan: {$sqliteFile}\n");
    exit(1);
}

@mkdir(dirname($outputFile), 0777, true);

$pdo = new PDO('sqlite:' . $sqliteFile);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

function mysqlIdentifier(string $name): string
{
    return '`' . str_replace('`', '``', $name) . '`';
}

function mysqlValue(mixed $value): string
{
    if ($value === null) {
        return 'NULL';
    }
    if (is_int($value) || is_float($value)) {
        return (string) $value;
    }
    return "'" . str_replace(["\\", "\0", "\n", "\r", "'", "\x1a"], ["\\\\", "\\0", "\\n", "\\r", "''", "\\Z"], (string) $value) . "'";
}

function mysqlType(array $column): string
{
    $declared = strtoupper(trim((string) $column['type']));

    if ($declared === '' || str_contains($declared, 'INT')) {
        if ((int) $column['pk'] === 1) {
            return 'BIGINT UNSIGNED';
        }
        return str_contains($declared, 'TINY') ? 'TINYINT' : 'BIGINT';
    }
    if (str_contains($declared, 'CHAR') || str_contains($declared, 'CLOB') || str_contains($declared, 'TEXT')) {
        if (preg_match('/\bVARCHAR\s*\(\s*(\d+)\s*\)/i', $declared, $matches)) {
            return 'VARCHAR(' . $matches[1] . ')';
        }
        if (str_contains($declared, 'VARCHAR')) {
            return 'VARCHAR(255)';
        }
        return 'TEXT';
    }
    if (str_contains($declared, 'REAL') || str_contains($declared, 'FLOA') || str_contains($declared, 'DOUB')) {
        return 'DOUBLE';
    }
    if (str_contains($declared, 'DECIMAL') || str_contains($declared, 'NUMERIC')) {
        if (preg_match('/\(([^)]+)\)/', $declared, $matches)) {
            return 'DECIMAL(' . $matches[1] . ')';
        }
        return 'DECIMAL(12,2)';
    }
    if (str_contains($declared, 'BLOB')) {
        return 'LONGBLOB';
    }
    if (str_contains($declared, 'DATETIME') || str_contains($declared, 'TIMESTAMP')) {
        return 'DATETIME';
    }
    if (str_contains($declared, 'DATE')) {
        return 'DATE';
    }
    if (str_contains($declared, 'TIME')) {
        return 'TIME';
    }
    return 'TEXT';
}

$tables = [];
$statement = $pdo->query("SELECT name, sql FROM sqlite_master WHERE type = 'table' AND name NOT LIKE 'sqlite_%' ORDER BY name");
foreach ($statement as $row) {
    $tables[$row['name']] = $row['sql'];
}

$sql = <<<'SQL'
-- HONDA BINTANG MOTOR - TiDB/MySQL Full Database Export
-- Generated from the actual application database

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;
SET SQL_MODE = 'NO_AUTO_VALUE_ON_ZERO';

SQL;

foreach ($tables as $table => $sqliteCreateSql) {
    $tableIdentifier = mysqlIdentifier($table);
    $columns = $pdo->query('PRAGMA table_info(' . str_replace("'", "''", $table) . ')')->fetchAll(PDO::FETCH_ASSOC);
    $definitions = [];
    $primaryKeys = [];

    foreach ($columns as $column) {
        $name = mysqlIdentifier($column['name']);
        $definition = $name . ' ' . mysqlType($column);

        if ((int) $column['pk'] === 1) {
            $primaryKeys[] = $name;
        }

        if ((int) $column['notnull'] === 1 || (int) $column['pk'] === 1) {
            $definition .= ' NOT NULL';
        }

        if ((int) $column['pk'] === 1 && stripos($sqliteCreateSql, 'INTEGER PRIMARY KEY') !== false) {
            $definition .= ' AUTO_INCREMENT';
        }

        if ($column['dflt_value'] !== null) {
            $default = (string) $column['dflt_value'];
            if (str_starts_with($default, "'") && str_ends_with($default, "'")) {
                $definition .= ' DEFAULT ' . $default;
            } elseif (strtoupper($default) === 'CURRENT_TIMESTAMP') {
                $definition .= ' DEFAULT CURRENT_TIMESTAMP';
            } elseif (is_numeric($default)) {
                $definition .= ' DEFAULT ' . $default;
            }
        }

        $definitions[] = $definition;
    }

    if ($primaryKeys) {
        $definitions[] = 'PRIMARY KEY (' . implode(', ', $primaryKeys) . ')';
    }

    $indexStatement = $pdo->query("PRAGMA index_list('" . str_replace("'", "''", $table) . "')");
    foreach ($indexStatement as $index) {
        if ((int) $index['unique'] !== 1) {
            continue;
        }
        $indexName = (string) $index['name'];
        $indexColumns = $pdo->query("PRAGMA index_info('" . str_replace("'", "''", $indexName) . "')")->fetchAll(PDO::FETCH_ASSOC);
        $names = array_map(fn ($item) => mysqlIdentifier($item['name']), $indexColumns);
        $definitions[] = 'UNIQUE KEY ' . mysqlIdentifier($indexName) . ' (' . implode(', ', $names) . ')';
    }

    $foreignKeys = $pdo->query("PRAGMA foreign_key_list('" . str_replace("'", "''", $table) . "')")->fetchAll(PDO::FETCH_ASSOC);
    $groupedForeignKeys = [];
    foreach ($foreignKeys as $foreignKey) {
        $id = (int) $foreignKey['id'];
        $groupedForeignKeys[$id][] = $foreignKey;
    }
    foreach ($groupedForeignKeys as $foreignRows) {
        $first = $foreignRows[0];
        $localColumns = array_map(fn ($row) => mysqlIdentifier($row['from']), $foreignRows);
        $foreignColumns = array_map(fn ($row) => mysqlIdentifier($row['to']), $foreignRows);
        $onDelete = strtoupper((string) $first['on_delete']);
        $onUpdate = strtoupper((string) $first['on_update']);
        $constraint = 'CONSTRAINT ' . mysqlIdentifier('fk_' . $table . '_' . $first['from']) .
            ' FOREIGN KEY (' . implode(', ', $localColumns) . ')' .
            ' REFERENCES ' . mysqlIdentifier($first['table']) . ' (' . implode(', ', $foreignColumns) . ')' .
            ($onDelete === 'NO ACTION' ? '' : ' ON DELETE ' . $onDelete) .
            ($onUpdate === 'NO ACTION' ? '' : ' ON UPDATE ' . $onUpdate);
        $definitions[] = $constraint;
    }

    $sql .= "\nDROP TABLE IF EXISTS {$tableIdentifier};\n";
    $sql .= "CREATE TABLE {$tableIdentifier} (\n    " . implode(",\n    ", $definitions) . "\n) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;\n";

    $rowStatement = $pdo->query('SELECT * FROM ' . mysqlIdentifier($table));
    $rows = $rowStatement->fetchAll(PDO::FETCH_ASSOC);
    if (! $rows) {
        continue;
    }

    $columnNames = array_keys($rows[0]);
    $quotedColumnNames = implode(', ', array_map(mysqlIdentifier(...), $columnNames));
    $values = [];
    foreach ($rows as $row) {
        $values[] = '(' . implode(', ', array_map(mysqlValue(...), array_values($row))) . ')';
    }
    foreach (array_chunk($values, 100) as $chunk) {
        $sql .= "INSERT INTO {$tableIdentifier} ({$quotedColumnNames}) VALUES\n";
        $sql .= '    ' . implode(",\n    ", $chunk) . ";\n";
    }
}

$sql .= "\nSET FOREIGN_KEY_CHECKS = 1;\n";

file_put_contents($outputFile, $sql);

echo "SQL export created: {$outputFile}\n";
echo 'Tables: ' . count($tables) . "\n";
