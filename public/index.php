<?php

$isLocal = PHP_SAPI === 'cli-server';

ini_set('display_errors', $isLocal ? '1' : '0');
error_reporting(E_ALL);

require_once __DIR__ . '/../src/functions.php';

$notes = [];
$loadError = '';

try {
    $notes = loadNotes(__DIR__ . '/../data/notes.json');
} catch (RuntimeException $exception) {
    $loadError = $exception->getMessage();
}

render('list', [
    'appName' => 'Менеджер заметок',
    'appVersion' => '0.1',
    'notes' => $notes,
    'loadError' => $loadError,
]);