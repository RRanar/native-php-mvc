<?php

require_once __DIR__ . '/../app/core/Database.php';

$db = Database::getConnection();

$sql = file_get_contents(__DIR__ . '/../sql/schema.sql');
$db->exec($sql);

echo "Migration completed\n";
