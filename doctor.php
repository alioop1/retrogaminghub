<?php
// doctor.php - סקריפט אבחון מערכת מקיף
ini_set('display_errors', 1);
error_reporting(E_ALL);

echo "<html dir='rtl'><head><meta charset='utf-8'><title>סקריפט אבחון</title></head><body style='font-family: Arial; background:#181818; color:#eee; padding:20px; direction:rtl;'>";
echo "<h1 style='color:#00e5ff;'>🩺 סקריפט אבחון מערכת (Doctor)</h1>";
echo "<hr style='border-color:#333;'>";

// 1. בדיקת Config
if (!file_exists('includes/config.php')) {
    echo "<h3 style='color:#ff4444;'>❌ קובץ includes/config.php חסר!</h3>";
} else {
    require_once 'includes/config.php';
    echo "<h3 style='color:#00ff00;'>✅ קובץ Config נטען (BASE_URL: " . BASE_URL . ").</h3>";
}

// 2. בדיקת מסד נתונים
require_once 'includes/db.php';
try {
    $pdo = getPDO();
    $stmt = $pdo->query("SELECT COUNT(*) as c FROM games");
    $count = $stmt->fetch()['c'];
    echo "<h3 style='color:#00ff00;'>✅ חיבור למסד הנתונים תקין. יש $count משחקים בטבלה.</h3>";

    $stmt = $pdo->query("SELECT DISTINCT platform FROM games WHERE platform IS NOT NULL");
    $dbPlatforms = $stmt->fetchAll(PDO::FETCH_COLUMN);
    echo "<p><b>פלטפורמות שנמצאו בטבלת המשחקים (SQL):</b><br> <span style='color:#aaa;'>" . implode(', ', $dbPlatforms) . "</span></p>";
} catch (Exception $e) {
    echo "<h3 style='color:#ff4444;'>❌ שגיאת מסד נתונים: " . $e->getMessage() . "</h3>";
}

echo "<hr style='border-color:#333;'>";

// 3. בדיקת הקונסולות שמוגדרות בעיצוב האתר
$consolesFile = __DIR__ . '/data/consoles.php';
$consoleKeys = [];
if (!file_exists($consolesFile)) {
    echo "<h3 style='color:#ff4444;'>❌ קובץ data/consoles.php חסר!</h3>";
} else {
    $consoles = require $consolesFile;
    if (is_array($consoles)) {
        echo "<h3 style='color:#00ff00;'>✅ קובץ consoles.php (עיצוב הקונסולות) נטען.</h3>";
        $consoleKeys = array_keys($consoles);
        echo "<p><b>קונסולות שהוגדרו באתר שלך:</b><br> <span style='color:#aaa;'>" . implode(', ', $consoleKeys) . "</span></p>";
    } else {
        echo "<h3 style='color:#ff4444;'>❌ קובץ consoles.php פגום ולא מחזיר מערך!</h3>";
    }
}

echo "<hr style='border-color:#333;'>";

// 4. בדיקת השאיבה של המשחקים וההתאמה לעיצוב
$gamesFile = __DIR__ . '/data/games.php';
if (!file_exists($gamesFile)) {
    echo "<h3 style='color:#ff4444;'>❌ קובץ data/games.php חסר!</h3>";
} else {
    $games = require $gamesFile;
    if (is_array($games)) {
        echo "<h3 style='color:#00ff00;'>✅ קובץ games.php תקין ושואב נתונים.</h3>";
        $gameKeys = array_keys($games);
        
        echo "<h2 style='color:#ffeb3b;'>⚡ מבחן ההתאמה (האם המשחקים מתחברים לעיצוב?):</h2>";
        $hasErrors = false;
        
        foreach ($gameKeys as $gk) {
            $gameCount = count($games[$gk]);
            if (in_array($gk, $consoleKeys)) {
                echo "<div style='color:#00ff00; margin-bottom:10px;'>✔️ קונסולה <b>$gk</b> תואמת לעיצוב. נטענו אליה $gameCount משחקים שיוצגו באתר.</div>";
            } else {
                $hasErrors = true;
                echo "<div style='background:#b90000; color:#fff; padding:10px; margin-bottom:10px; border-radius:5px;'>❌ <b>שגיאה קריטית:</b> $gameCount משחקים נשאבו תחת הקונסולה <b>$gk</b>, אבל הקונסולה הזו לא קיימת בקובץ `consoles.php` שלך! האתר יעלים אותם לחלוטין.</div>";
            }
        }
        
        if (!$hasErrors) {
            echo "<h3 style='color:#00ff00;'>הכל נראה מושלם מבחינת הקוד. אם עדיין לא עובד, זה בעיית Cache (זיכרון מטמון) בשרת.</h3>";
        }
    } else {
        echo "<h3 style='color:#ff4444;'>❌ קובץ games.php לא מחזיר נתונים כמו שצריך! (הוא מחזיר " . gettype($games) . ")</h3>";
    }
}

echo "</body></html>";
?>