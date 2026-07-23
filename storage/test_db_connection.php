<?php
require __DIR__ . '/../config/database.php';

try {
    $db = getDb();
    $stmt = $db->query("SELECT current_database() AS dbname, current_user AS usr");
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    echo json_encode([
        'connected' => true,
        'database' => $row['dbname'],
        'user' => $row['usr'],
    ]);
} catch (Throwable $e) {
    echo json_encode([
        'connected' => false,
        'error' => $e->getMessage(),
    ]);
}
