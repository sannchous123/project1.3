<?php
$file = __DIR__ . '/audit_report.txt';
if (file_exists($file)) {
    header('Content-Type: text/plain; charset=utf-8');
    header('Content-Disposition: attachment; filename="audit_report.txt"');
    readfile($file);
} else {
    echo 'Файл отчёта не найден.';
}
exit();