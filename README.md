# Frigate Snapshot

Symcon-Modul: Geht die Ausloeser-Variable (Boolean) auf `true`, holt es das aktuelle Bild einer Frigate-Kamera (`/api/<kamera>/latest.jpg`) und zeigt es im Medienobjekt **Foto** unter der Instanz. Pro Kamera eine Instanz.

## Installation

Den Ordner `SymconFrigate` nach `modules/` von Symcon kopieren (oder per Modulverwaltung von der Git-URL), Dienst neu starten, Instanz "Frigate Snapshot" anlegen.

## Einstellungen

| Feld | Bedeutung |
|---|---|
| Frigate-Adresse | z.B. `http://frigate.local:5000` (Port 5000 ohne Anmeldung) |
| Kameraname | genau wie in Frigate, z.B. `Tuer`, `Aussen` |
| Ausloeser | Boolean-Variable. Jede Aktualisierung auf `true` macht ein Foto |

Liefert Frigate kein JPEG (falscher Kameraname, Frigate weg), bleibt das letzte Foto stehen, die Instanz zeigt Fehler 201, Details im Debug.

## Funktionen

```php
FSNAP_Snapshot($id); // sofort ein Foto, true bei Erfolg
```

## Test

```bash
php -d zend.assertions=1 -d assert.exception=1 .test/live.php http://frigate.local:5000 Tuer
```
