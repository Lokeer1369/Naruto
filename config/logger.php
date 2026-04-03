<?php
function logError($message, $context = []) {
    $logFile = __DIR__ . '/../logs/error.log';
    $date = date('Y-m-d H:i:s');
    $contextStr = json_encode($context);
    $logEntry = "[$date] $message $contextStr" . PHP_EOL;
    file_put_contents($logFile, $logEntry, FILE_APPEND);
}