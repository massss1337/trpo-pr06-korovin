<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= escapeHtml($data['appName']) ?></title>
    <link rel="stylesheet" href="/style.css">
</head>
<body>
    <header>
        <h1><?= escapeHtml($data['appName']) ?></h1>
        <p>Практическая работа №6</p>
        <p>Версия приложения: <?= escapeHtml($data['appVersion']) ?></p>
    </header>

    <main>
        <section>
            <h2>Заметки</h2>

            <?php if ($data['loadError'] !== ''): ?>
                <p class="error">
                    <?= escapeHtml($data['loadError']) ?>
                </p>
            <?php elseif ($data['notes'] === []): ?>
                <p>Заметок пока нет.</p>
            <?php else: ?>
                <p>Всего заметок: <?= count($data['notes']) ?></p>

                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th scope="col">ID</th>
                                <th scope="col">Название</th>
                                <th scope="col">Состояние</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($data['notes'] as $note): ?>
                                <tr>
                                    <td><?= $note['id'] ?></td>
                                    <td>
                                        <?= escapeHtml($note['title']) ?>
                                    </td>
                                    <td>
                                        <span class="status <?= $note['done']
                                            ? 'done'
                                            : 'pending' ?>">
                                            <?= $note['done']
                                                ? 'Выполнено'
                                                : 'В работе' ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </section>
    </main>
</body>
</html>