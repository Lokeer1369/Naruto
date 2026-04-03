<?php
require_once '../config.php';

$cacheFile = __DIR__ . '/../../cache/categories.json';
$cacheTime = 3600; // 1 час

if (file_exists($cacheFile) && (time() - filemtime($cacheFile)) < $cacheTime) {
    readfile($cacheFile);
    exit;
}

try {
    $stmt = $pdo->query("SELECT * FROM categories ORDER BY id");
    $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $json = json_encode($categories, JSON_UNESCAPED_UNICODE);
    file_put_contents($cacheFile, $json);
    echo $json;
} catch (PDOException $e) {
    logError('Ошибка при выполнении запроса', ['error' => $e->getMessage()]);
    sendError('Внутренняя ошибка сервера', 500);
}
?>