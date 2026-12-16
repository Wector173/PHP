<?php
declare(strict_types=1);

/**
 * Консольная игра «Глухая бабушка».
 *
 * Чтобы завершить разговор, пользователь должен ввести ровно "ПОКА!"
 * отдельной строкой три раза подряд. Любая другая строка сбрасывает счётчик.
 */

function toUpperUtf8(string $value): string
{
    if (function_exists('mb_strtoupper')) {
        return mb_strtoupper($value, 'UTF-8');
    }

    // Запасной вариант для систем без расширения mbstring.
    return strtr(strtoupper($value), [
        'а' => 'А', 'б' => 'Б', 'в' => 'В', 'г' => 'Г', 'д' => 'Д',
        'е' => 'Е', 'ё' => 'Ё', 'ж' => 'Ж', 'з' => 'З', 'и' => 'И',
        'й' => 'Й', 'к' => 'К', 'л' => 'Л', 'м' => 'М', 'н' => 'Н',
        'о' => 'О', 'п' => 'П', 'р' => 'Р', 'с' => 'С', 'т' => 'Т',
        'у' => 'У', 'ф' => 'Ф', 'х' => 'Х', 'ц' => 'Ц', 'ч' => 'Ч',
        'ш' => 'Ш', 'щ' => 'Щ', 'ъ' => 'Ъ', 'ы' => 'Ы', 'ь' => 'Ь',
        'э' => 'Э', 'ю' => 'Ю', 'я' => 'Я',
    ]);
}

function grandmaShoutBack(?int &$lastYear): string
{
    // Не повторяем предыдущий год подряд.
    do {
        $year = random_int(1930, 1950);
    } while ($year === $lastYear);

    $lastYear = $year;
    return "НЕТ, НИ РАЗУ С {$year} ГОДА!";
}

$goodbyePhrase = 'ПОКА!';
$consecutiveGoodbyes = 0;
$lastYear = null;

echo "ЧЕГО СКАЗАТЬ-ТО ХОТЕЛ, МИЛОК?!\n";

while (true) {
    echo '> ';
    $input = fgets(STDIN);

    if ($input === false) {
        // Например, если ввод был закрыт сочетанием Ctrl+D / Ctrl+Z.
        echo "\nДО СВИДАНИЯ, МИЛЫЙ!\n";
        break;
    }

    $message = trim($input);
    $normalizedMessage = toUpperUtf8($message);

    // Засчитывается только отдельная строка, точно равная «ПОКА!».
    // Несколько прощаний в одной строке не считаются несколькими попытками.
    if ($normalizedMessage === $goodbyePhrase) {
        $consecutiveGoodbyes++;

        if ($consecutiveGoodbyes === 3) {
            echo "ДО СВИДАНИЯ, МИЛЫЙ!\n";
            break;
        }
    } else {
        // Любое другое сообщение прерывает последовательность прощаний.
        $consecutiveGoodbyes = 0;
    }

    // Бабушка считает криком любое сообщение, оканчивающееся на '!'.
    $isShouting = preg_match('/!\s*$/u', $message) === 1;

    if ($isShouting) {
        echo grandmaShoutBack($lastYear) . "\n";
    } else {
        echo "АСЬ?! ГОВОРИ ГРОМЧЕ, ВНУЧЕК!\n";
    }
}
