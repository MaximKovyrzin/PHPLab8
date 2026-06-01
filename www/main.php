<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title><?= $title ?? 'Мой блог' ?></title>
    <link rel="stylesheet" href="/titles/www//styles/styles.css">
</head>
<body>

<table class="layout">
    <tr>
        <td colspan="2" class="header">
            Мой блог
        </td>
    </tr>
    <tr>
        <td>
            <?php if (isset($content)): ?>
              <?= $content ?>
            <?php else: ?>
                <h2>Статья 1</h2>
                <p>Всем привет, это текст первой статьи</p>
                <hr>

                <h2>Статья 2</h2>
                <p>Всем привет, это текст второй статьи</p>
            <?php endif; ?>
        </td>

        <td width="300px" class="sidebar">
            <div class="sidebarHeader">Меню</div>
            <ul>
              <li><a href="/titles/www/main.php">Главная страница</a></li>
              <li><a href="/titles/www/about-me">Обо мне</a></li>
              <li><a href="/titles/www/hello/Максим">Поприветствовать</a></li>
              <li><a href="/titles/www/bye/Максим">Попрощаться</a></li>
            </ul>
        </td>
    </tr>
    <tr>
        <td class="footer" colspan="2">Все права защищены (c) Мой блог</td>
    </tr>
</table>

</body>
</html>