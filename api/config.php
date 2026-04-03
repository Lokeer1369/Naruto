<?php
header("Content-Security-Policy: default-src 'self'");
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE');
header('Access-Control-Allow-Headers: Content-Type');

require_once __DIR__ . '/../config/db.php';

function sendJson($data, $statusCode = 200) {
    http_response_code($statusCode);
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

function sendError($message, $statusCode = 400) {
    sendJson(['error' => $message], $statusCode);
}

function logError($message, $context = []) {
    $logDir = __DIR__ . '/../logs';
    if (!is_dir($logDir)) {
        mkdir($logDir, 0755, true);
    }
    $logFile = $logDir . '/error.log';
    $date = date('Y-m-d H:i:s');
    $contextStr = !empty($context) ? ' ' . json_encode($context, JSON_UNESCAPED_UNICODE) : '';
    $logEntry = "[$date] $message$contextStr" . PHP_EOL;
    file_put_contents($logFile, $logEntry, FILE_APPEND);
}

function checkMethod($method) {
    if ($_SERVER['REQUEST_METHOD'] !== $method) {
        sendError("Метод не разрешен. Ожидался $method", 405);
    }
}
?>