<?php

$isLocal = PHP_SAPI === 'cli-server';

ini_set('display_errors', $isLocal ? '1' : '0');
error_reporting(E_ALL);

require_once __DIR__ . '/../src/functions.php';

$notesPath = __DIR__ . '/../data/notes.json';

$notes = [];
$loadError = '';
$saveError = '';
$errors = [];

$input = [
    'title' => '',
    'done' => false,
];

try {
    $notes = loadNotes($notesPath);
} catch (RuntimeException $exception) {
    $loadError = $exception->getMessage();
}

$requestMethod = $_SERVER['REQUEST_METHOD'] ?? 'GET';

if ($requestMethod === 'POST') {
    $input['title'] = normalizeText($_POST['title'] ?? '');
    $input['done'] = normalizeText($_POST['done'] ?? '') === '1';

    $errors = validateNoteInput($input['title']);

    if ($loadError === '' && $errors === []) {
        try {
            addNote(
                $notesPath,
                $input['title'],
                $input['done']
            );

            header('Location: /?added=1', true, 303);
            exit;
        } catch (RuntimeException $exception) {
            $saveError = $exception->getMessage();
        }
    }
}

$added = $requestMethod === 'GET'
    && ($_GET['added'] ?? '') === '1';

render('list', [
    'appName' => 'Менеджер заметок',
    'appVersion' => '0.2',
    'notes' => $notes,
    'loadError' => $loadError,
    'saveError' => $saveError,
    'errors' => $errors,
    'input' => $input,
    'added' => $added,
]);