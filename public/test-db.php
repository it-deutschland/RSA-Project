<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../src/config/Database.php';

use RSA21\Config\Database;

try {
    $db = Database::getInstance();
    $connection = $db->getConnection();
    echo "✓ Datenbankverbindung erfolgreich!";
} catch (Exception $e) {
    echo "✗ Fehler: " . $e->getMessage();
}
?>