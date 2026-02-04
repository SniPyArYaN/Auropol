<?php
require_once __DIR__ . '/db.php';

function getProductBySlug($slug) {
    global $pdo;

    $stmt = $pdo->prepare(
        "SELECT * FROM products WHERE slug = :slug LIMIT 1"
    );
    $stmt->execute(['slug' => $slug]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}
