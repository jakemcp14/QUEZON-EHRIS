<?php
// Simple test file to see if device can reach server
$logFile = '../tmp/logs/zkteco_test.log';
$logData = "\n" . str_repeat('=', 50) . "\n";
$logData .= date('Y-m-d H:i:s') . " - Request received\n";
$logData .= "Method: " . $_SERVER['REQUEST_METHOD'] . "\n";
$logData .= "URL: " . $_SERVER['REQUEST_URI'] . "\n";
$logData .= "POST: " . print_r($_POST, true) . "\n";
$logData .= "GET: " . print_r($_GET, true) . "\n";
$logData .= "Raw Input: " . file_get_contents('php://input') . "\n";
$logData .= "Headers: " . print_r(getallheaders(), true) . "\n";

file_put_contents($logFile, $logData, FILE_APPEND);

echo "OK";
?>

