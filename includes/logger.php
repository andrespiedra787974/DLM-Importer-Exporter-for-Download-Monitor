<?php
function dlm_aei_log($msg) {
    $dir = wp_upload_dir()['basedir'] . '/dlm-alfresco/logs/';
    if (!file_exists($dir)) mkdir($dir, 0755, true);

    file_put_contents(
        $dir . 'import_' . date('Y-m-d') . '.log',
        '[' . date('H:i:s') . '] ' . $msg . PHP_EOL,
        FILE_APPEND
    );
}