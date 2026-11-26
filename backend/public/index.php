<?php

declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../config/database.php';

try {
    $db = getDatabaseConnection();

    $db->query('SELECT 1');

    http_response_code(200);

    echo json_encode([
        'success' => true,
        'message' => 'Amar Dokan API is running.',
        'data' => [
            'database' => 'connected',
            'environment' => 'development'
        ]
    ]);

} catch (Throwable $e) {

    http_response_code(500);

    echo json_encode([
        'success' => false,
        'message' => 'Server or database error.',
        'data' => null
    ]);
}