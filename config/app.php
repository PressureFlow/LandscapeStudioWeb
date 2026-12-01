<?php

// Физический путь к корню сайта
define('PROJECT_ROOT', dirname(__DIR__));

// Определяем адрес сайта автоматически
$document_root = realpath($_SERVER['DOCUMENT_ROOT']);
$project_root = realpath(PROJECT_ROOT);

$base_path = '';

if (
    $document_root !== false &&
    $project_root !== false &&
    strpos($project_root, $document_root) === 0
) {
    $base_path = substr($project_root, strlen($document_root));
}

$base_path = str_replace('\\', '/', $base_path);
$base_path = rtrim($base_path, '/');

define('BASE_URL', $base_path);
