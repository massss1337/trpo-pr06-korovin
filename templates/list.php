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

        <p>
            Версия приложения:
            <?= escapeHtml($data['appVersion']) ?>
        </p>
    </header>

    <main>
        <?php if ($data['added']): ?>
            <p class="success">
                Заметка успешно добавлена.
            </p>
        <?php endif; ?>

        <section>
            <h2>Заметки</h2>

            <?php if ($data['loadError'] !== ''): ?>
                <p class="error">
                    <?= escapeHtml($data['loadError']) ?>
                </p>
            <?php elseif ($data['notes'] === []): ?>
                <p>Заметок пока нет.</p>
            <?php else: ?>
                <p>
                    Всего заметок:
                    <?= count($data['notes']) ?>
                </p>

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
                                        <span class="status <?= $note['done'] ? 'done' : 'pending' ?>">
                                            <?= $note['done'] ? 'Выполнено' : 'В работе' ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </section>

        <section>
            <h2>Добавить заметку</h2>

            <?php if ($data['loadError'] !== ''): ?>
                <p>
                    Для добавления заметок сначала устраните
                    ошибку загрузки хранилища.
                </p>
            <?php else: ?>
                <?php if ($data['saveError'] !== ''): ?>
                    <p class="error">
                        <?= escapeHtml($data['saveError']) ?>
                    </p>
                <?php endif; ?>

                <form method="post" action="/" novalidate>
                    <div class="field">
                        <label for="title">Название заметки</label>

                        <textarea
                            id="title"
                            name="title"
                            rows="3"
                            maxlength="200"
                            required
                        ><?= escapeHtml($data['input']['title']) ?></textarea>

                        <?php if (isset($data['errors']['title'])): ?>
                            <p class="error">
                                <?= escapeHtml($data['errors']['title']) ?>
                            </p>
                        <?php endif; ?>
                    </div>

                    <label class="checkbox-field" for="done">
                        <input
                            type="checkbox"
                            id="done"
                            name="done"
                            value="1"
                            <?= $data['input']['done'] ? 'checked' : '' ?>
                        >

                        Уже выполнено
                    </label>

                    <button type="submit">Добавить заметку</button>
                </form>
            <?php endif; ?>
        </section>
    </main>
</body>
</html>