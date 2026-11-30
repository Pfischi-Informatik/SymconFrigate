<?php

declare(strict_types=1);

/**
 * Holt das aktuelle Bild einer Kamera ueber Frigates HTTP-API (/api/<kamera>/latest.jpg).
 * Wirft eine Exception, wenn kein JPEG zurueckkommt: Frigate liefert bei falschen
 * Pfaden seine Weboberflaeche (HTML) mit Status 200 aus.
 */
function frigateFetchSnapshot(string $host, string $camera): string
{
    $url = rtrim($host, '/') . '/api/' . rawurlencode($camera) . '/latest.jpg';
    $ch = curl_init($url);
    curl_setopt_array($ch, [CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 10, CURLOPT_CONNECTTIMEOUT => 5]);
    $body = curl_exec($ch);
    $code = curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
    $error = curl_error($ch);
    if ($body === false) {
        throw new RuntimeException("$url: $error");
    }
    if ($code !== 200 || substr($body, 0, 3) !== "\xFF\xD8\xFF") {
        throw new RuntimeException("$url: HTTP $code, kein JPEG: " . substr(strip_tags($body), 0, 100));
    }
    return $body;
}
