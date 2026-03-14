<?php
// data/games.php - גרסת ביצועים מקסימליים ואופטימיזציית זיכרון

// חיבור מאובטח לקבצי המערכת שלך
require_once dirname(__DIR__) . '/includes/config.php';
require_once dirname(__DIR__) . '/includes/db.php';

$pdo = getPDO();

// שליפה חכמה: רק מה שצריך, ורק משחקים שיש להם קונסולה (חוסך המון זיכרון שרת!)
$stmt = $pdo->query("
    SELECT id, title, platform, rom_url, cover_image, upload_date, description_he, description 
    FROM games 
    WHERE platform IS NOT NULL AND platform != ''
");

$allGames = [];

// המיפוי המושלם לפי מה שראינו ב-test.php ולפי consoles.php שלך
$platformMap = [
    'mame2003plus' => 'arcade',
    'mame'         => 'arcade',
    'psx'          => 'playstation',
    'ps1'          => 'playstation',
    'nes'          => 'nes',
    'snes'         => 'snes',
    'n64'          => 'n64',
    'gba'          => 'gba',
    'psp'          => 'psp',
    'genesis'      => 'genesis',
    'saturn'       => 'saturn',
    'turbografx'   => 'turbografx'
];

$myHost = parse_url(BASE_URL, PHP_URL_HOST);

// שימוש ב-while במקום fetchAll כדי לא לפוצץ את זיכרון ה-RAM של השרת
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    // ניקוי רווחים מיותרים משם הפלטפורמה במסד
    $dbPlatform = strtolower(trim($row['platform']));
    $consoleSlug = $platformMap[$dbPlatform] ?? $dbPlatform;

    // יצירת לינק בטוח וחוקי
    $cleanTitle = preg_replace('/[^A-Za-z0-9]+/i', '-', strtolower(trim($row['title'])));
    $slug = trim($cleanTitle, '-') . '-' . $row['id'];

    // חיבור ל-Proxy רק אם זה לינק חיצוני
    $romUrl = $row['rom_url'] ?? '';
    if (!empty($romUrl) && preg_match('/^https?:\/\//i', $romUrl) && strpos($romUrl, $myHost) === false) {
        $playRomUrl = BASE_URL . '/proxy.php?url=' . urlencode($romUrl);
    } else {
        $playRomUrl = $romUrl;
    }

    $cover = !empty($row['cover_image']) ? $row['cover_image'] : BASE_URL . '/assets/images/default_cover.png';

    // הזרקה נכונה למערך
    $allGames[$consoleSlug][] = [
        'id'      => $row['id'],
        'slug'    => $slug,
        'name'    => trim($row['title']),
        'year'    => !empty($row['upload_date']) ? date('Y', strtotime($row['upload_date'])) : date('Y'),
        'players' => 1,
        'rom'     => $playRomUrl,
        'cover'   => $cover,
        'desc'    => $row['description_he'] ?? ($row['description'] ?? '')
    ];
}

// === טריק סודי לבדיקה ===
// אם תכנס לאתר שלך עם התוספת ?debug=1 בסוף הקישור (לדוגמה: revyou.sbs/?debug=1)
// זה יציג לך על המסך את כל המערך כדי שנוכל לראות בעין שהכל עובד.
if (isset($_GET['debug']) && $_GET['debug'] == '1') {
    echo "<html dir='ltr'><body style='background:#111; color:#0f0;'><pre>";
    print_r(array_keys($allGames)); // מציג אילו קונסולות נטענו
    echo "\n\nמשחקים ב-arcade:\n";
    print_r(array_slice($allGames['arcade'] ?? [], 0, 3)); // מציג 3 משחקים לדוגמה
    echo "</pre></body></html>";
    exit;
}

return $allGames;
?>