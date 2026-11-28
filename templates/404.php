<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Страница не найдена</title>

    <link rel="stylesheet" href="/style.css">
</head>
<body>
    <header>
        <h1><?= escapeHtml($data['appName']) ?></h1>

        <p>
            Версия приложения:
            <?= escapeHtml($data['appVersion']) ?>
        </p>
    </header>

    <main>
        <section>
            <h2>404 — страница не найдена</h2>

            <p>Запрошенной страницы нет в приложении.</p>

            <a href="/">Вернуться к заметкам</a>
        </section>
    </main>
</body>
</html>