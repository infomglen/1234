<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$pdo = new PDO('mysql:host=127.0.0.1;dbname=neateller', 'root', '');
$pdo->exec('SET NAMES utf8mb4');

echo "=== Checking for foreign references in static_options ===" . PHP_EOL;
$banned = ['xgenious', 'Sequoia', 'Sequoir', 'OXO', 'neateller', 'Neateller', 'shapon', 'Shawon', 'Hammond', 'Avenue Hammond', 'pianoforte', 'MBBS', 'DMC', 'BIRDEM'];
$rows = $pdo->query("SELECT id, option_name, option_value FROM static_options WHERE option_value != '' AND option_value IS NOT NULL")->fetchAll(PDO::FETCH_ASSOC);
foreach ($rows as $r) {
    foreach ($banned as $word) {
        if (stripos($r['option_value'], $word) !== false) {
            echo "FOUND '{$word}' in ID={$r['id']} {$r['option_name']}=" . mb_substr($r['option_value'],0,100) . PHP_EOL;
        }
    }
}

echo PHP_EOL . "=== Checking key_features ===" . PHP_EOL;
$rows = $pdo->query("SELECT id, lang, title, description, features FROM key_features")->fetchAll(PDO::FETCH_ASSOC);
foreach ($rows as $r) {
    foreach ($banned as $word) {
        if (stripos($r['title'], $word) !== false || stripos($r['description'], $word) !== false || stripos($r['features'], $word) !== false) {
            echo "FOUND '{$word}' in key_features ID={$r['id']} lang={$r['lang']}" . PHP_EOL;
        }
    }
}

echo PHP_EOL . "=== Checking services_langs ===" . PHP_EOL;
$rows = $pdo->query("SELECT id, lang, title, description FROM services_langs")->fetchAll(PDO::FETCH_ASSOC);
foreach ($rows as $r) {
    foreach ($banned as $word) {
        if (stripos($r['title'], $word) !== false || stripos($r['description']??'', $word) !== false) {
            echo "FOUND '{$word}' in services_langs ID={$r['id']} lang={$r['lang']}" . PHP_EOL;
        }
    }
}

echo PHP_EOL . "=== Checking appointment_langs ===" . PHP_EOL;
$rows = $pdo->query("SELECT id, lang, title, designation, location, short_description FROM appointment_langs")->fetchAll(PDO::FETCH_ASSOC);
foreach ($rows as $r) {
    foreach ($banned as $word) {
        if (stripos($r['title'], $word) !== false || stripos($r['location']??'', $word) !== false || stripos($r['short_description']??'', $word) !== false) {
            echo "FOUND '{$word}' in appointment_langs ID={$r['id']} lang={$r['lang']}" . PHP_EOL;
        }
    }
}

echo PHP_EOL . "=== Checking blog_langs ===" . PHP_EOL;
$rows = $pdo->query("SELECT id, lang, title, author, content FROM blog_langs")->fetchAll(PDO::FETCH_ASSOC);
foreach ($rows as $r) {
    foreach ($banned as $word) {
        if (stripos($r['title'], $word) !== false || stripos($r['author'], $word) !== false || stripos($r['content']??'', $word) !== false) {
            echo "FOUND '{$word}' in blog_langs ID={$r['id']} lang={$r['lang']}" . PHP_EOL;
        }
    }
}

echo PHP_EOL . "=== Checking testimonials ===" . PHP_EOL;
$rows = $pdo->query("SELECT id, lang, name, designation, description FROM testimonials")->fetchAll(PDO::FETCH_ASSOC);
foreach ($rows as $r) {
    foreach ($banned as $word) {
        if (stripos($r['name'], $word) !== false || stripos($r['description']??'', $word) !== false) {
            echo "FOUND '{$word}' in testimonials ID={$r['id']} lang={$r['lang']}" . PHP_EOL;
        }
    }
}

echo PHP_EOL . "=== Checking widgets ===" . PHP_EOL;
$rows = $pdo->query("SELECT id, widget_name, widget_content FROM widgets")->fetchAll(PDO::FETCH_ASSOC);
foreach ($rows as $r) {
    $c = unserialize($r['widget_content']);
    if (is_array($c)) {
        foreach ($c as $k=>$v) {
            if (is_string($v)) {
                foreach ($banned as $word) {
                    if (stripos($v, $word) !== false) {
                        echo "FOUND '{$word}' in widget ID={$r['id']} ({$r['widget_name']}) key={$k}" . PHP_EOL;
                    }
                }
            }
        }
    }
}

echo PHP_EOL . "=== Checking menus ===" . PHP_EOL;
$rows = $pdo->query("SELECT id, title, content FROM menus")->fetchAll(PDO::FETCH_ASSOC);
foreach ($rows as $r) {
    foreach ($banned as $word) {
        if (stripos($r['content'], $word) !== false) {
            echo "FOUND '{$word}' in menu ID={$r['id']} ({$r['title']})" . PHP_EOL;
        }
    }
}

echo PHP_EOL . "=== Checking social_icons URLs ===" . PHP_EOL;
$rows = $pdo->query("SELECT id, icon, url FROM social_icons WHERE url != '' AND url IS NOT NULL")->fetchAll(PDO::FETCH_ASSOC);
foreach ($rows as $r) { echo "ID={$r['id']} icon={$r['icon']} url={$r['url']}" . PHP_EOL; }

echo PHP_EOL . "=== Done ===" . PHP_EOL;
