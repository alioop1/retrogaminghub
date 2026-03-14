<?php
// Add/edit games here. Place ROM files in roms/[console]/
// 'rom' => full URL to ROM file (local or CDN)
return [

  /* ==================== ARCADE ==================== */
  'arcade' => [
    ['slug'=>'1942',            'name'=>'1942',               'year'=>1984,'players'=>2,'rom'=>BASE_URL.'/roms/arcade/1942.zip',      'cover'=>BASE_URL.'/images/covers/arcade/1942.jpg'],
    ['slug'=>'street-fighter-2','name'=>'Street Fighter II',  'year'=>1991,'players'=>2,'rom'=>BASE_URL.'/roms/arcade/sf2.zip',       'cover'=>BASE_URL.'/images/covers/arcade/sf2.jpg'],
    ['slug'=>'pac-man',         'name'=>'Pac-Man',            'year'=>1980,'players'=>1,'rom'=>BASE_URL.'/roms/arcade/puckman.zip',   'cover'=>BASE_URL.'/images/covers/arcade/pacman.jpg'],
    ['slug'=>'metal-slug',      'name'=>'Metal Slug',         'year'=>1996,'players'=>2,'rom'=>BASE_URL.'/roms/arcade/mslug.zip',    'cover'=>BASE_URL.'/images/covers/arcade/mslug.jpg'],
    ['slug'=>'mortal-kombat',   'name'=>'Mortal Kombat',      'year'=>1992,'players'=>2,'rom'=>BASE_URL.'/roms/arcade/mk.zip',       'cover'=>BASE_URL.'/images/covers/arcade/mk.jpg'],
    ['slug'=>'contra',          'name'=>'Contra',             'year'=>1987,'players'=>2,'rom'=>BASE_URL.'/roms/arcade/contra.zip',   'cover'=>BASE_URL.'/images/covers/arcade/contra.jpg'],
  ],

  /* ==================== NES ==================== */
  'nes' => [
    ['slug'=>'super-mario-bros','name'=>'Super Mario Bros',   'year'=>1985,'players'=>2,'rom'=>BASE_URL.'/roms/nes/smb.nes',         'cover'=>BASE_URL.'/images/covers/nes/smb.jpg'],
    ['slug'=>'mega-man-2',      'name'=>'Mega Man 2',         'year'=>1988,'players'=>1,'rom'=>BASE_URL.'/roms/nes/mm2.nes',         'cover'=>BASE_URL.'/images/covers/nes/mm2.jpg'],
    ['slug'=>'castlevania',     'name'=>'Castlevania',        'year'=>1986,'players'=>1,'rom'=>BASE_URL.'/roms/nes/castlevania.nes', 'cover'=>BASE_URL.'/images/covers/nes/castlevania.jpg'],
    ['slug'=>'contra-nes',      'name'=>'Contra',             'year'=>1988,'players'=>2,'rom'=>BASE_URL.'/roms/nes/contra.nes',      'cover'=>BASE_URL.'/images/covers/nes/contra.jpg'],
  ],

  /* ==================== SNES ==================== */
  'snes' => [
    ['slug'=>'super-mario-world',       'name'=>'Super Mario World',        'year'=>1990,'players'=>2,'rom'=>BASE_URL.'/roms/snes/smw.sfc',      'cover'=>BASE_URL.'/images/covers/snes/smw.jpg'],
    ['slug'=>'street-fighter-2-turbo',  'name'=>'Street Fighter II Turbo',  'year'=>1993,'players'=>2,'rom'=>BASE_URL.'/roms/snes/sf2turbo.sfc', 'cover'=>BASE_URL.'/images/covers/snes/sf2t.jpg'],
    ['slug'=>'donkey-kong-country',     'name'=>'Donkey Kong Country',      'year'=>1994,'players'=>2,'rom'=>BASE_URL.'/roms/snes/dkc.sfc',      'cover'=>BASE_URL.'/images/covers/snes/dkc.jpg'],
  ],

  /* ==================== N64 ==================== */
  'n64' => [
    ['slug'=>'super-mario-64',      'name'=>'Super Mario 64',           'year'=>1996,'players'=>1,'rom'=>BASE_URL.'/roms/n64/sm64.z64',      'cover'=>BASE_URL.'/images/covers/n64/sm64.jpg'],
    ['slug'=>'zelda-ocarina',       'name'=>'Zelda: Ocarina of Time',   'year'=>1998,'players'=>1,'rom'=>BASE_URL.'/roms/n64/oot.z64',       'cover'=>BASE_URL.'/images/covers/n64/oot.jpg'],
    ['slug'=>'goldeneye-007',       'name'=>'GoldenEye 007',            'year'=>1997,'players'=>4,'rom'=>BASE_URL.'/roms/n64/goldeneye.z64', 'cover'=>BASE_URL.'/images/covers/n64/goldeneye.jpg'],
  ],

  /* ==================== GENESIS ==================== */
  'genesis' => [
    ['slug'=>'sonic-the-hedgehog', 'name'=>'Sonic the Hedgehog', 'year'=>1991,'players'=>1,'rom'=>BASE_URL.'/roms/genesis/sonic.md', 'cover'=>BASE_URL.'/images/covers/genesis/sonic.jpg'],
    ['slug'=>'streets-of-rage-2',  'name'=>'Streets of Rage 2',  'year'=>1992,'players'=>2,'rom'=>BASE_URL.'/roms/genesis/sor2.md',  'cover'=>BASE_URL.'/images/covers/genesis/sor2.jpg'],
  ],

  /* ==================== PLAYSTATION ==================== */
  'playstation' => [
    ['slug'=>'crash-bandicoot', 'name'=>'Crash Bandicoot',  'year'=>1996,'players'=>1,'rom'=>BASE_URL.'/roms/psx/crash.bin','cover'=>BASE_URL.'/images/covers/psx/crash.jpg'],
    ['slug'=>'final-fantasy-7', 'name'=>'Final Fantasy VII', 'year'=>1997,'players'=>1,'rom'=>BASE_URL.'/roms/psx/ff7.bin',  'cover'=>BASE_URL.'/images/covers/psx/ff7.jpg'],
  ],
];
