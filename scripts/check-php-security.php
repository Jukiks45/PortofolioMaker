<?php

/**
 * Cek apakah runtime PHP sudah dipatch untuk advisory keamanan PHP
 * yang dirilis pada 19 November 2026.
 *
 * Advisory terkait:
 * - CVE-2026-129289 (PHP-FPM request smuggling / unauthenticated RCE)
 * - CVE-2026-126714 (session file corruption / phpAfterShell)
 * - CVE-2026-115560 (session serializer mismatch)
 *
 * Jalankan dengan: php scripts/check-php-security.php
 * atau: composer check-php
 *
 * Script ini hanya memeriksa versi. Patch PHP tetap harus dipasang
 * di server (package manager / hosting / XAMPP), bukan lewat repo ini.
 */

$fixed = [
    '8.2' => [80236, '8.2.36'],
    '8.3' => [80337, '8.3.37'],
    '8.4' => [80428, '8.4.28'],
    '8.5' => [80513, '8.5.13'],
];

$current = PHP_VERSION;
$currentId = PHP_VERSION_ID;
$branch = PHP_MAJOR_VERSION . '.' . PHP_MINOR_VERSION;

echo "PHP runtime : {$current}" . PHP_EOL;
echo "PHP binary  : " . PHP_BINARY . PHP_EOL;
echo PHP_EOL;

if (PHP_MAJOR_VERSION > 8 || (PHP_MAJOR_VERSION === 8 && PHP_MINOR_VERSION >= 6)) {
    echo "[OK] Branch PHP {$branch} lebih baru dari branch yang terdampak advisory." . PHP_EOL;
    exit(0);
}

if (!isset($fixed[$branch])) {
    echo "[GAGAL] PHP {$branch} sudah End of Life / tidak didukung." . PHP_EOL;
    echo "         Tidak ada patch untuk branch ini. Upgrade ke PHP 8.3.37+, 8.4.28+, atau 8.5.13+." . PHP_EOL;
    exit(1);
}

[$minimumId, $minimumVersion] = $fixed[$branch];

if ($currentId >= $minimumId) {
    echo "[OK] PHP {$current} sudah dipatch (minimal {$minimumVersion} untuk branch {$branch})." . PHP_EOL;
    exit(0);
}

echo "[GAGAL] PHP {$current} masih rentan." . PHP_EOL;
echo "         Update ke PHP {$minimumVersion} atau lebih baru." . PHP_EOL;
echo "         Rilis patch: PHP 8.2.36 / 8.3.37 / 8.4.28 / 8.5.13 (19 November 2026)." . PHP_EOL;
exit(1);
