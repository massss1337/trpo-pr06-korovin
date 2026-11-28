<?php

$isLocal = PHP_SAPI === 'cli-server';

ini_set('display_errors', $isLocal ? '1' : '0');
error_reporting(E_ALL);

require_once __DIR__ . '/../src/functions.php';

$appName = 'Менеджер заметок';
$appVersion = '1.0';

$page = $_GET['page'] ?? 'list';

if (!is_string($page) || $page !== 'list') {
    http_response_code(404);

    render('404', [
        'appName' => $appName,
        'appVersion' => $appVersion,
    ]);

    exit;
}

session_name('TRPOPR06');
session_start();

$_SESSION['display_name'] ??= 'Гость';

$notesPath = __DIR__ . '/../data/notes.json';
$usersPath = __DIR__ . '/../dataset/users.json';

$notes = [];
$users = [];

$loadError = '';
$usersError = '';
$saveError = '';
$sessionError = '';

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

try {
    $users = loadUsers($usersPath);
} catch (RuntimeException $exception) {
    $usersError = $exception->getMessage();
}

$requestMethod = $_SERVER['REQUEST_METHOD'] ?? 'GET';

if ($requestMethod === 'POST') {
    $action = normalizeText($_POST['action'] ?? '');

    if ($action === 'add_note') {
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
    } elseif ($action === 'set_user') {
        $rawUserId = normalizeText($_POST['user_id'] ?? '');

        $userId = filter_var(
            $rawUserId,
            FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 1]]
        );

        if ($usersError !== '') {
            $sessionError = 'Список пользователей недоступен.';
        } elseif ($userId === false || !isset($users[$userId])) {
            $sessionError = 'Выберите пользователя из списка.';
        } else {
            $_SESSION['user_id'] = $users[$userId]['id'];
            $_SESSION['display_name'] = $users[$userId]['name'];

            header('Location: /?user=changed', true, 303);
            exit;
        }
    } elseif ($action === 'clear_user') {
        unset(
            $_SESSION['user_id'],
            $_SESSION['display_name']
        );

        header('Location: /?user=cleared', true, 303);
        exit;
    } else {
        $sessionError = 'Неизвестное действие формы.';
    }
}

$added = $requestMethod === 'GET'
    && ($_GET['added'] ?? '') === '1';

$sessionMessage = '';

if ($requestMethod === 'GET') {
    $userStatus = normalizeText($_GET['user'] ?? '');

    if ($userStatus === 'changed') {
        $sessionMessage = 'Пользователь сохранён в сессии.';
    } elseif ($userStatus === 'cleared') {
        $sessionMessage = 'Выбор пользователя сброшен.';
    }
}

render('list', [
    'appName' => $appName,
    'appVersion' => $appVersion,
    'notes' => $notes,
    'users' => $users,
    'loadError' => $loadError,
    'usersError' => $usersError,
    'saveError' => $saveError,
    'sessionError' => $sessionError,
    'sessionMessage' => $sessionMessage,
    'displayName' => $_SESSION['display_name'],
    'currentUserId' => $_SESSION['user_id'] ?? 0,
    'errors' => $errors,
    'input' => $input,
    'added' => $added,
]);