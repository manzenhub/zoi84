<?php
// Ručno generisanje svih stranica iz komandne linije: php admin/build-cli.php
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
require __DIR__ . '/lib/core.php';
foreach (build_all() as $f) echo $f, "\n";
