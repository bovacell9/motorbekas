<?php
function h($s) {
    return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
}

function db_log($msg) {
    $file = __DIR__ . DIRECTORY_SEPARATOR . 'db_errors.log';
    $line = date('Y-m-d H:i:s') . " - " . $msg . PHP_EOL;
    @file_put_contents($file, $line, FILE_APPEND | LOCK_EX);
}

?>
