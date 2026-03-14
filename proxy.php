<?php
// proxy.php — ROM CORS Streaming Proxy

if (!isset($_GET['url'])) {
    http_response_code(400);
    exit('Missing url parameter');
}

$url = $_GET['url'];

// חסימת ניסיונות פריצה - רק כתובות רשת
if (!preg_match('/^https?:\/\//i', $url)) {
    http_response_code(403);
    exit('Forbidden');
}

$headers = [
    'User-Agent: Mozilla/5.0 (Windows NT 10.0; Win64; x64)',
    'Accept: */*',
    'Accept-Encoding: identity',
];

// תמיכה ב-HTTP_RANGE לטובת זרימה חלקה (Streaming) של ROMs כבדים
if (isset($_SERVER['HTTP_RANGE'])) {
    $headers[] = 'Range: ' . $_SERVER['HTTP_RANGE'];
    http_response_code(206);
}

header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, OPTIONS');
header('Access-Control-Allow-Headers: Range');

// טיפול מהיר בבקשות OPTIONS
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

$ch = curl_init();
curl_setopt_array($ch, [
    CURLOPT_URL             => $url,
    CURLOPT_RETURNTRANSFER  => false, // הזרמת הנתונים ישירות ללקוח, חוסך משאבי שרת
    CURLOPT_FOLLOWLOCATION  => true,
    CURLOPT_MAXREDIRS       => 5,
    CURLOPT_SSL_VERIFYPEER  => false,
    CURLOPT_HTTPHEADER      => $headers,
    CURLOPT_BUFFERSIZE      => 1024 * 512, // חצי מגה באפר לכל מנה
    
    CURLOPT_HEADERFUNCTION  => function ($curl, $header) {
        $len       = strlen($header);
        $lowHeader = strtolower($header);

        if (strpos($lowHeader, 'content-type:')        === 0 ||
            strpos($lowHeader, 'content-length:')      === 0 ||
            strpos($lowHeader, 'accept-ranges:')       === 0 ||
            strpos($lowHeader, 'content-range:')       === 0 ||
            strpos($lowHeader, 'content-disposition:') === 0) {
            header($header, false);
        }
        return $len;
    }
]);

curl_exec($ch);

if (curl_errno($ch)) {
    http_response_code(500);
}

curl_close($ch);
?>