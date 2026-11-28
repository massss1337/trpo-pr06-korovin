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

        <p>
            Текущий пользователь:
            <strong><?= escapeHtml($data['displayName']) ?></strong>
        </p>
    </header>

    <main>
        <?php if ($data['added']): ?>
            <p class="success">
                Заметка успешно добавлена.
            </p>
        <?php endif; ?>

        <?php if ($data['sessionMessage'] !== ''): ?>
            <p class="success">
                <?= escapeHtml($data['sessionMessage']) ?>
            </p>
        <?php endif; ?>

        <section>
            <h2>Пользователь</h2>

            <?php if ($data['sessionError'] !== ''): ?>
                <p class="error">
                    <?= escapeHtml($data['sessionError']) ?>
                </p>
            <?php endif; ?>

            <?php if ($data['usersError'] !== ''): ?>
                <p class="error">
                    <?= escapeHtml($data['usersError']) ?>
                </p>
            <?php elseif ($data['users'] === []): ?>
                <p>Список пользователей пуст.</p>
            <?php endif; ?>

            <div class="session-controls">
                <?php if ($data['usersError'] === '' && $data['users'] !== []): ?>
                    <form method="post" action="/" novalidate>
                        <input type="hidden" name="action" value="set_user">

                        <div class="field">
                            <label for="user_id">Выберите пользователя</label>

                            <select id="user_id" name="user_id" required>
                                <option value="">Выберите пользователя</option>

                                <?php foreach ($data['users'] as $user): ?>
                                    <option
                                        value="<?= $user['id'] ?>"
                                        <?= $data['currentUserId'] === $user['id'] ? 'selected' : '' ?>
                                    >
                                        <?= escapeHtml($user['name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <button type="submit">Сохранить пользователя</button>
                    </form>
                <?php endif; ?>

                <form method="post" action="/">
                    <input type="hidden" name="action" value="clear_user">

                    <button type="submit" class="secondary">
                        Сбросить пользователя
                    </button>
                </form>
            </div>
        </section>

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
                    <input type="hidden" name="action" value="add_note">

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