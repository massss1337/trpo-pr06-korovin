<?php

require_once __DIR__ . '/../src/functions.php';

function checkStorage(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException('FAIL: ' . $message);
    }

    echo 'PASS: ' . $message . PHP_EOL;
}

function expectStorageError(callable $action, string $message): void
{
    try {
        $action();
    } catch (RuntimeException $exception) {
        echo 'PASS: ' . $message . PHP_EOL;
        return;
    }

    throw new RuntimeException('FAIL: ' . $message);
}

$testPath = tempnam(sys_get_temp_dir(), 'trpo06_');

if ($testPath === false) {
    throw new RuntimeException('Не удалось создать временный файл.');
}

try {
    $initialNotes = loadNotes(__DIR__ . '/../dataset/notes.json');

    saveJsonData($testPath, $initialNotes);

    checkStorage(
        loadNotes($testPath) === $initialNotes,
        'Исходные заметки сохраняются и загружаются без изменений'
    );

    addNote($testPath, 'Тестовая заметка', true);

    $notes = loadNotes($testPath);
    $lastNote = $notes[count($notes) - 1];

    checkStorage(
        count($notes) === count($initialNotes) + 1
        && $lastNote['id'] === 3
        && $lastNote['title'] === 'Тестовая заметка'
        && $lastNote['done'] === true,
        'Новая заметка сохраняется с ID и состоянием'
    );

    checkStorage(
        array_slice($notes, 0, count($initialNotes)) === $initialNotes,
        'Добавление не изменяет существующие заметки'
    );

    checkStorage(
        validateNoteInput(normalizeText('   ')) !== [],
        'Название из пробелов отклоняется'
    );

    checkStorage(
        validateNoteInput(str_repeat('я', 200)) === []
        && validateNoteInput(str_repeat('я', 201)) !== [],
        'Ограничение длины учитывает русские символы'
    );

    saveJsonData($testPath, [
        [
            'id' => 7,
            'title' => 'Заметка с пропуском идентификаторов',
            'done' => false,
        ],
    ]);

    addNote($testPath, 'Следующая заметка', false);

    $notes = loadNotes($testPath);

    checkStorage(
        $notes[1]['id'] === 8,
        'Новый ID формируется корректно при пропусках'
    );

    saveJsonData($testPath, []);

    checkStorage(
        loadNotes($testPath) === [],
        'Пустой список заметок загружается'
    );

    addNote($testPath, 'Первая заметка', false);

    $notes = loadNotes($testPath);

    checkStorage(
        count($notes) === 1
        && $notes[0]['id'] === 1
        && $notes[0]['done'] === false,
        'В пустое хранилище добавляется заметка с ID 1'
    );

    file_put_contents($testPath, '{"broken":');

    expectStorageError(
        fn() => loadNotes($testPath),
        'Повреждённый JSON вызывает обрабатываемую ошибку'
    );

    saveJsonData($testPath, [
        [
            'id' => 1,
            'title' => 'Неверное состояние',
            'done' => 'yes',
        ],
    ]);

    expectStorageError(
        fn() => loadNotes($testPath),
        'Неверная структура заметки отклоняется'
    );

    if (!unlink($testPath)) {
        throw new RuntimeException('Не удалось удалить временный файл.');
    }

    expectStorageError(
        fn() => loadNotes($testPath),
        'Отсутствующий файл вызывает обрабатываемую ошибку'
    );
} finally {
    if (is_file($testPath)) {
        unlink($testPath);
    }
}

echo 'Все проверки хранилища пройдены.' . PHP_EOL;