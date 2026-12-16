<?php
declare(strict_types=1);

require __DIR__ . '/includes/session.php';

$feedback = null;
$feedbackType = 'info';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $submittedCsrf = (string) ($_POST['csrf_token'] ?? '');
    $sessionCsrf = (string) ($_SESSION['csrf_token'] ?? '');

    if ($submittedCsrf === '' || $sessionCsrf === '' || !hash_equals($sessionCsrf, $submittedCsrf)) {
        $feedback = 'Сессия формы устарела. Обновите страницу и попробуйте ещё раз.';
        $feedbackType = 'error';
    } elseif (!isset($_SESSION['captcha_code'])) {
        $feedback = 'Срок действия CAPTCHA истёк. Обновите изображение и попробуйте ещё раз.';
        $feedbackType = 'error';
    } else {
        $expectedCode = (string) $_SESSION['captcha_code'];
        $userCode = strtoupper(trim((string) ($_POST['captcha'] ?? '')));

        // CAPTCHA одноразовая: после проверки старый код больше не принимается.
        unset($_SESSION['captcha_code']);

        if ($userCode !== '' && hash_equals(strtoupper($expectedCode), $userCode)) {
            $feedback = 'Правильно! CAPTCHA введена верно.';
            $feedbackType = 'success';
        } else {
            $feedback = 'Неправильно. Попробуйте ещё раз и внимательно посмотрите на изображение.';
            $feedbackType = 'error';
        }
    }
}

$csrfToken = htmlspecialchars((string) $_SESSION['csrf_token'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
?>
<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Демонстрационное PHP-приложение для проверки CAPTCHA с использованием SVG и сессий.">
    <title>Регистрация — проверка CAPTCHA</title>
    <style>
        :root {
            color-scheme: light;
            font-family: Arial, Helvetica, sans-serif;
            background: #f3f5f9;
            color: #202636;
        }

        * { box-sizing: border-box; }

        body {
            min-height: 100vh;
            margin: 0;
            display: grid;
            place-items: center;
            padding: 28px 16px;
        }

        main {
            width: min(100%, 520px);
            padding: clamp(24px, 5vw, 42px);
            background: #fff;
            border: 1px solid #e3e8f0;
            border-radius: 20px;
            box-shadow: 0 18px 55px rgba(34, 48, 74, .10);
        }

        h1 { margin: 0 0 10px; font-size: clamp(2rem, 6vw, 2.6rem); }
        .lead { margin: 0 0 24px; color: #667085; line-height: 1.55; }

        .captcha-frame {
            display: block;
            width: 100%;
            max-width: 340px;
            height: auto;
            aspect-ratio: 340 / 90;
            border: 1px solid #d6deea;
            border-radius: 10px;
            background: #f5f5e8;
        }

        .captcha-row {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 12px;
            margin: 14px 0 18px;
        }

        label { display: block; margin-bottom: 8px; font-weight: 700; }

        input {
            width: 100%;
            min-height: 48px;
            padding: 10px 13px;
            border: 1px solid #c9d2df;
            border-radius: 9px;
            font-size: 1.05rem;
        }

        input:focus {
            outline: 3px solid rgba(47, 111, 237, .18);
            border-color: #2f6fed;
        }

        button {
            min-height: 44px;
            padding: 10px 16px;
            border: 0;
            border-radius: 9px;
            background: #255edb;
            color: #fff;
            font-size: 1rem;
            font-weight: 700;
            cursor: pointer;
        }

        button:hover { background: #174bbd; }
        button.secondary { background: #edf2fb; color: #29456f; }
        button.secondary:hover { background: #dfe8f8; }

        .actions { display: flex; flex-wrap: wrap; gap: 10px; margin-top: 18px; }

        .feedback {
            margin-top: 22px;
            padding: 13px 15px;
            border-radius: 10px;
            line-height: 1.45;
        }
        .feedback.success { background: #e8f8ef; color: #146c3b; }
        .feedback.error { background: #fff0ef; color: #a52c25; }
        .feedback.info { background: #eef4ff; color: #244b91; }

        .hint { margin: 16px 0 0; color: #7a8495; font-size: .9rem; line-height: 1.5; }
    </style>
</head>
<body>
<main>
    <header>
        <h1>Регистрация</h1>
        <p class="lead">Для продолжения введите символы, которые изображены на картинке.</p>
    </header>

    <form method="post" action="">
        <input type="hidden" name="csrf_token" value="<?= $csrfToken ?>">

        <img
            class="captcha-frame"
            id="captcha-image"
            src="captcha-image.php?v=<?= (string) time() ?>"
            alt="Изображение CAPTCHA с проверочной строкой"
            width="340"
            height="90"
        >

        <div class="captcha-row">
            <label for="captcha">Введите строку</label>
            <input
                id="captcha"
                name="captcha"
                type="text"
                maxlength="6"
                minlength="5"
                autocomplete="off"
                autocapitalize="off"
                spellcheck="false"
                required
                aria-describedby="captcha-help"
            >
        </div>

        <p class="hint" id="captcha-help">Используйте латинские буквы и цифры. Регистр букв не имеет значения.</p>

        <div class="actions">
            <button type="submit">Проверить</button>
            <button class="secondary" type="button" id="refresh-captcha">Обновить CAPTCHA</button>
        </div>
    </form>

    <?php if ($feedback !== null): ?>
        <p class="feedback <?= htmlspecialchars($feedbackType, ENT_QUOTES, 'UTF-8') ?>" role="status">
            <?= htmlspecialchars($feedback, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>
        </p>
    <?php endif; ?>

    <p class="hint">Проверочная строка хранится в PHP-сессии и не передаётся в поле формы или HTML-код страницы.</p>
</main>

<script>
    const captchaImage = document.getElementById('captcha-image');
    const refreshButton = document.getElementById('refresh-captcha');

    refreshButton.addEventListener('click', () => {
        captchaImage.src = `captcha-image.php?v=${Date.now()}`;
    });
</script>
</body>
</html>
