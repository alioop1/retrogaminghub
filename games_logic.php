<?php
// games_logic.php - קובץ הלוגיקה והכנת הנתונים למשחק
require_once __DIR__ . '/db.php';

/**
 * פונקציה לשליפת רשימת משחקים (למשל לעמוד הבית)
 */
function getGamesList($limit = 50, $offset = 0) {
    $pdo = getPDO(); // שימוש בפונקציה מהקובץ db.php שלך
    
    $stmt = $pdo->prepare("SELECT id, title, platform, genres, cover_image, play_count FROM games ORDER BY upload_date DESC LIMIT ? OFFSET ?");
    $stmt->bindValue(1, $limit, PDO::PARAM_INT);
    $stmt->bindValue(2, $offset, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll();
}

/**
 * פונקציה לשליפת משחק יחיד לקראת הפעלה (Play)
 */
function getGameForPlay($gameId) {
    $pdo = getPDO();
    
    $stmt = $pdo->prepare("SELECT * FROM games WHERE id = ?");
    $stmt->execute([$gameId]);
    $game = $stmt->fetch();

    if (!$game) {
        return null; // המשחק לא נמצא
    }

    $romUrl = $game['rom_url'];
    
    // מזהה את הדומיין שלך מתוך קובץ ה-config
    $myHost = parse_url(BASE_URL, PHP_URL_HOST);
    
    // בודק אם הלינק הוא חיצוני (מתחיל ב-http ולא יושב על הדומיין שלך)
    if (!empty($romUrl) && preg_match('/^https?:\/\//i', $romUrl) && strpos($romUrl, $myHost) === false) {
        // מנתב את ה-ROM דרך קובץ ה-Proxy שלך
        $game['play_rom_url'] = BASE_URL . '/proxy.php?url=' . urlencode($romUrl);
    } else {
        // לינק פנימי שכבר יושב אצלך
        $game['play_rom_url'] = $romUrl;
    }

    // הגדרת תמונת ברירת מחדל אם אין קאבר
    if (empty($game['cover_image'])) {
        $game['cover_image'] = BASE_URL . '/assets/images/default_cover.png'; 
    }

    return $game;
}
?>