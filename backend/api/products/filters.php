<?php
require_once __DIR__ . '/../../config/cors.php';
require_once __DIR__ . '/../../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

try {
    // Get all categories
    $stmt = $pdo->prepare("SELECT * FROM categories WHERE active = 1 ORDER BY name");
    $stmt->execute();
    $categories = $stmt->fetchAll();
    
    // Get all brands
    $stmt = $pdo->prepare("SELECT * FROM brands WHERE active = 1 ORDER BY name");
    $stmt->execute();
    $brands = $stmt->fetchAll();
    
    http_response_code(200);
    echo json_encode([
        'categories' => $categories,
        'brands' => $brands
    ]);
    
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Failed to fetch filters']);
}
