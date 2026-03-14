<?php
// ── Site ──────────────────────────────────────────────────
define('SITE_NAME',    'RETRO.IL');
define('SITE_TAGLINE', 'PLAY RETRO GAMES ONLINE');
define('BASE_URL',     'http://revyou.sbs');
define('VERSION',      '1.1.0');

// ── EmulatorJS CDN ────────────────────────────────────────
define('EMULATOR_CDN', 'https://cdn.emulatorjs.org/stable/data/');

// ── BIOS path ─────────────────────────────────────────────
define('BIOS_URL', BASE_URL . '/roms/bios/');

// ── Database ──────────────────────────────────────────────
define('DB_HOST',    'localhost');
define('DB_NAME',    'u361644476_retromobile');
define('DB_USER',    'u361644476_retromobile');
define('DB_PASS',    ';wg0Ldjp9A');
define('DB_CHARSET', 'utf8mb4');

// ── Paths ─────────────────────────────────────────────────
define('ROOT_PATH', dirname(__DIR__) . '/');
define('DATA_PATH', ROOT_PATH . 'data/');

session_start();
