<?php
declare(strict_types=1);

require __DIR__ . '/includes/session.php';

// Символы, которые сложно перепутать визуально (например, 0/O и 1/I исключены).
$alphabet = '23456789abcdefghjkmnpqrstuvwxyz';
$codeLength = random_int(5, 6);
$code = '';

for ($i = 0; $i < $codeLength; $i++) {
    $code .= $alphabet[random_int(0, strlen($alphabet) - 1)];
}

// Единственное место хранения правильного ответа — серверная сессия.
$_SESSION['captcha_code'] = $code;
session_write_close();

header('Content-Type: image/svg+xml; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');
header('X-Content-Type-Options: nosniff');

$width = 340;
$height = 90;
$characters = str_split($code);

$svg = [];
$svg[] = '<?xml version="1.0" encoding="UTF-8"?>';
$svg[] = sprintf(
    '<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="%d" height="%d" viewBox="0 0 %d %d" role="img" aria-label="CAPTCHA">',
    $width,
    $height,
    $width,
    $height
);
$svg[] = '<title>Проверочная строка CAPTCHA</title>';
$svg[] = '<image href="assets/noise.jpg" x="0" y="0" width="340" height="90" preserveAspectRatio="none" />';
$svg[] = '<rect x="0" y="0" width="340" height="90" fill="#ffffff" opacity="0.13" />';

// Случайные линии и точки добавляют помехи, но не закрывают символы.
for ($i = 0; $i < 9; $i++) {
    $x1 = random_int(0, $width);
    $y1 = random_int(0, $height);
    $x2 = random_int(0, $width);
    $y2 = random_int(0, $height);
    $opacity = random_int(18, 42) / 100;
    $stroke = ['#263a1e', '#66502d', '#2d5264', '#6b3f70'][random_int(0, 3)];

    $svg[] = sprintf(
        '<path d="M%d %d L%d %d" stroke="%s" stroke-width="%d" opacity="%.2f" fill="none" />',
        $x1, $y1, $x2, $y2, $stroke, random_int(1, 2), $opacity
    );
}

$startX = $codeLength === 5 ? 43 : 24;
$step = $codeLength === 5 ? 63 : 57;

foreach ($characters as $index => $character) {
    $x = $startX + ($index * $step) + random_int(-4, 4);
    $y = random_int(56, 67);
    $fontSize = random_int(34, 41);
    $rotation = random_int(-13, 13);
    $color = ['#263126', '#47352b', '#254a52', '#3c303f'][random_int(0, 3)];

    $svg[] = sprintf(
        '<text x="%d" y="%d" font-family="DejaVu Sans, Arial, sans-serif" font-size="%d" font-weight="700" fill="%s" transform="rotate(%d %d %d)">%s</text>',
        $x,
        $y,
        $fontSize,
        $color,
        $rotation,
        $x,
        $y - 12,
        htmlspecialchars($character, ENT_QUOTES | ENT_XML1, 'UTF-8')
    );
}

// Мелкие полупрозрачные точки создают дополнительную визуальную защиту.
for ($i = 0; $i < 28; $i++) {
    $cx = random_int(2, $width - 2);
    $cy = random_int(2, $height - 2);
    $r = random_int(1, 2);
    $opacity = random_int(20, 50) / 100;
    $svg[] = sprintf(
        '<circle cx="%d" cy="%d" r="%d" fill="#24342a" opacity="%.2f" />',
        $cx, $cy, $r, $opacity
    );
}

$svg[] = '<rect x="0.5" y="0.5" width="339" height="89" rx="5" ry="5" fill="none" stroke="#66704e" opacity="0.5" />';
$svg[] = '</svg>';

echo implode("\n", $svg);
