<?php
// Xero Boxart Repo uses specific folder names like "PSX", "ARCADE", "N64"
// Inside each folder, the console image is called "_console.png" or "console.png"
// But after checking his repo structure, the consoles are actually inside the "_mixes" or just as thumbnails.
// To ensure it ALWAYS works and never breaks, we will use direct reliable URLs for the consoles.

return [
  'playstation' => [
    'name'        => 'PlayStation',
    'core'        => 'pcsx_rearmed',
    'color'       => '#0070cc',
    'icon'        => 'psx',
    'ext'         => 'bin',
    // Sony PlayStation 1
    'console_img' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/9/95/PSX-Console-wController.png/800px-PSX-Console-wController.png',
  ],
  'arcade' => [
    'name'        => 'Arcade',
    'core'        => 'mame2003',
    'color'       => '#ff8c00',
    'icon'        => 'arcade',
    'ext'         => 'zip',
    'featured'    => true,
    // Arcade Cabinet
    'console_img' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/c/ca/Arcade_cabinet.png/800px-Arcade_cabinet.png',
  ],
  'n64' => [
    'name'        => 'Nintendo 64',
    'core'        => 'mupen64plus_next',
    'color'       => '#009ac7',
    'icon'        => 'n64',
    'ext'         => 'z64',
    // Nintendo 64
    'console_img' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/0/02/N64-Console-Set.png/800px-N64-Console-Set.png',
  ],
  'snes' => [
    'name'        => 'Super Nintendo',
    'core'        => 'snes9x',
    'color'       => '#e4000f',
    'icon'        => 'snes',
    'ext'         => 'sfc',
    // SNES
    'console_img' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/3/31/SNES-Console-Set.png/800px-SNES-Console-Set.png',
  ],
  'nes' => [
    'name'        => 'Nintendo',
    'core'        => 'fceumm',
    'color'       => '#e4000f',
    'icon'        => 'nes',
    'ext'         => 'nes',
    // NES
    'console_img' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/8/82/NES-Console-Set.png/800px-NES-Console-Set.png',
  ],
  'genesis' => [
    'name'        => 'SEGA Genesis',
    'core'        => 'genesis_plus_gx',
    'color'       => '#ffffff',
    'icon'        => 'genesis',
    'ext'         => 'md',
    // Sega Genesis
    'console_img' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/a/a1/Sega-Genesis-Mod2-Set.png/800px-Sega-Genesis-Mod2-Set.png',
  ],
  'gba' => [
    'name'        => 'Game Boy Advance',
    'core'        => 'mgba',
    'color'       => '#8b00ff',
    'icon'        => 'gba',
    'ext'         => 'gba',
    // GBA
    'console_img' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/7/7d/Nintendo-Game-Boy-Advance-Purple.png/800px-Nintendo-Game-Boy-Advance-Purple.png',
  ],
  'saturn' => [
    'name'        => 'SEGA Saturn',
    'core'        => 'yabause',
    'color'       => '#0099ff',
    'icon'        => 'saturn',
    'ext'         => 'bin',
    // Sega Saturn
    'console_img' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/1/12/Sega-Saturn-Console-Set-Mk1.png/800px-Sega-Saturn-Console-Set-Mk1.png',
  ],
  'turbografx' => [
    'name'        => 'TurboGrafx-16',
    'core'        => 'mednafen_pce',
    'color'       => '#ff9500',
    'icon'        => 'tg16',
    'ext'         => 'pce',
    'console_img' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/a/ad/TurboGrafx16-Console-Set.png/800px-TurboGrafx16-Console-Set.png',
  ],
  '3do' => [
    'name'        => '3DO',
    'core'        => 'opera',
    'color'       => '#aaaaaa',
    'icon'        => '3do',
    'ext'         => 'iso',
    'console_img' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/8/8e/3DO-FZ1-Console-Set.png/800px-3DO-FZ1-Console-Set.png',
  ]
];
