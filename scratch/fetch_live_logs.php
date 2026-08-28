<?php
$logFile = '/home/u406313474/domains/aadeo.digitalrubix.site/public_html/error_log';
if (file_exists($logFile)) {
    // Get last 20 lines
    $lines = file($logFile);
    $lastLines = array_slice($lines, -20);
    echo implode("", $lastLines);
} else {
    echo "No error log found at $logFile";
}
