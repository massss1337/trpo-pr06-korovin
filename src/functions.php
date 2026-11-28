<?php

function escapeHtml(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function loadJsonData(string $path): array
{
    if (!is_file($path) || !is_readable($path)) {
        throw new RuntimeException(
            'Файл ' . basename($path) . ' отсутствует или недоступен.'
        );
    }

    $contents = file_get_contents($path);

    if ($contents === false) {
        throw new RuntimeException(
            'Не удалось прочитать файл ' . basename($path) . '.'
        );
    }

    try {
        $data = json_decode($contents, true, 512, JSON_THROW_ON_ERROR);
    } catch (JsonException $exception) {
        throw new RuntimeException(
            'В файле ' . basename($path) . ' содержится некорректный JSON.'
        );
    }

    if (!is_array($data)) {
        throw new RuntimeException(
            'Файл ' . basename($path) . ' должен содержать массив данных.'
        );
    }

    return $data;
}

function loadNotes(string $path): array
{
    $notes = loadJsonData($path);

    foreach ($notes as $note) {
        if (
            !is_array($note) ||
            !isset($note['id'], $note['title'], $note['done']) ||
            !is_int($note['id']) ||
            $note['id'] <= 0 ||
            !is_string($note['title']) ||
            trim($note['title']) === '' ||
            !is_bool($note['done'])
        ) {
            throw new RuntimeException(
                'В файле заметок обнаружена запись с неверной структурой.'
            );
        }
    }

    return $notes;
}

function render(string $template, array $data): void
{
    $path = __DIR__ . '/../templates/' . $template . '.php';

    if (!is_file($path)) {
        throw new RuntimeException('Не найден шаблон страницы.');
    }

    require $path;
}

function saveJsonData(string $path, array $data): void
{
    if (!is_file($path) || !is_writable($path)) {
        throw new RuntimeException(
            'Файл ' . basename($path) . ' отсутствует или недоступен для записи.'
        );
    }

    try {
        $json = json_encode(
            $data,
            JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR
        );
    } catch (JsonException $exception) {
        throw new RuntimeException('Не удалось преобразовать данные в JSON.');
    }

    $json .= PHP_EOL;

    $writtenBytes = @file_put_contents($path, $json, LOCK_EX);

    if ($writtenBytes === false || $writtenBytes !== strlen($json)) {
        throw new RuntimeException(
            'Не удалось сохранить данные в файл ' . basename($path) . '.'
        );
    }
}

function normalizeText($value): string
{
    return is_string($value) ? trim($value) : '';
}

function validateNoteInput(string $title): array
{
    $errors = [];

    if ($title === '') {
        $errors['title'] = 'Введите название заметки.';
    } elseif (mb_strlen($title, 'UTF-8') > 200) {
        $errors['title'] = 'Название должно содержать не более 200 символов.';
    }

    return $errors;
}

function addNote(string $path, string $title, bool $done): void
{
    $notes = loadNotes($path);

    $maxId = 0;

    foreach ($notes as $note) {
        $maxId = max($maxId, $note['id']);
    }

    if ($maxId === PHP_INT_MAX) {
        throw new RuntimeException(
            'Невозможно сформировать идентификатор новой заметки.'
        );
    }

    $notes[] = [
        'id' => $maxId + 1,
        'title' => $title,
        'done' => $done,
    ];

    saveJsonData($path, $notes);
}

function loadUsers(string $path): array
{
    $rows = loadJsonData($path);
    $users = [];

    foreach ($rows as $row) {
        if (
            !is_array($row)
            || !isset($row['id'], $row['name'])
            || !is_int($row['id'])
            || $row['id'] <= 0
            || !is_string($row['name'])
            || trim($row['name']) === ''
        ) {
            throw new RuntimeException(
                'В файле пользователей обнаружена запись с неверной структурой.'
            );
        }

        if (isset($users[$row['id']])) {
            throw new RuntimeException(
                'В файле пользователей повторяется идентификатор.'
            );
        }

        $users[$row['id']] = [
            'id' => $row['id'],
            'name' => trim($row['name']),
        ];
    }

    return $users;
}