<?php

// php -d zend.assertions=1 -d assert.exception=1 .test/live.php [host] [kamera]
declare(strict_types=1);

require __DIR__ . '/../FrigateSnapshot/logic.php';

$host = $argv[1] ?? exit("Aufruf: live.php <frigate-url> [kamera]\n");
$camera = $argv[2] ?? 'Tuer';

$jpeg = frigateFetchSnapshot($host, $camera);
assert(strlen($jpeg) > 1000);
echo "ok: $camera liefert " . strlen($jpeg) . " Bytes JPEG\n";

try {
    frigateFetchSnapshot($host, 'GibtEsNicht');
    assert(false, 'unbekannte Kamera muss scheitern');
} catch (RuntimeException $e) {
    echo "ok: unbekannte Kamera abgelehnt ({$e->getMessage()})\n";
}
