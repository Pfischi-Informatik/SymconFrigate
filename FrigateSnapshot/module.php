<?php

declare(strict_types=1);

require_once __DIR__ . '/logic.php';

/**
 * Macht ein Foto von einer Frigate-Kamera, wenn die Ausloeser-Variable auf true geht,
 * und zeigt es im Medienobjekt "Foto" unter der Instanz.
 */
class FrigateSnapshot extends IPSModule
{
    // ====================================================================
    // Symcon
    // ====================================================================

    public function Create(): void
    {
        parent::Create();
        $this->RegisterPropertyString('Host', '');
        $this->RegisterPropertyString('Camera', '');
        $this->RegisterPropertyInteger('Trigger', 0);
        $this->RegisterAttributeInteger('Registered', 0);
    }

    public function ApplyChanges(): void
    {
        parent::ApplyChanges();

        $old = $this->ReadAttributeInteger('Registered');
        if ($old > 0) {
            $this->UnregisterMessage($old, VM_UPDATE);
        }
        $trigger = $this->ReadPropertyInteger('Trigger');
        if ($trigger > 0 && IPS_VariableExists($trigger)) {
            $this->RegisterMessage($trigger, VM_UPDATE);
            $this->RegisterReference($trigger);
        } else {
            $trigger = 0;
        }
        $this->WriteAttributeInteger('Registered', $trigger);

        $this->mediaId();
        $ok = $this->ReadPropertyString('Host') !== '' && $this->ReadPropertyString('Camera') !== '';
        $this->SetStatus($ok ? 102 : 104);
    }

    public function MessageSink($TimeStamp, $SenderID, $Message, $Data): void
    {
        // $Data[0] = neuer Wert. Jede Aktualisierung auf true loest aus, auch ohne Wertwechsel.
        if ($Message === VM_UPDATE && $SenderID === $this->ReadPropertyInteger('Trigger') && $Data[0] === true) {
            $this->Snapshot();
        }
    }

    // ====================================================================
    // Funktionen fuer Skripte
    // ====================================================================

    public function Snapshot(): bool
    {
        try {
            $jpeg = frigateFetchSnapshot($this->ReadPropertyString('Host'), $this->ReadPropertyString('Camera'));
        } catch (Throwable $e) {
            $this->SendDebug('Snapshot', $e->getMessage(), 0);
            $this->SetStatus(201);
            return false;
        }
        IPS_SetMediaContent($this->mediaId(), base64_encode($jpeg));
        $this->SetStatus(102);
        return true;
    }

    // ====================================================================
    // Intern
    // ====================================================================

    private function mediaId(): int
    {
        $id = @IPS_GetObjectIDByIdent('Foto', $this->InstanceID);
        if ($id === false) {
            $id = IPS_CreateMedia(1);
            IPS_SetParent($id, $this->InstanceID);
            IPS_SetIdent($id, 'Foto');
            IPS_SetName($id, 'Foto');
            IPS_SetMediaCached($id, true);
            IPS_SetMediaFile($id, 'media/frigate_' . $id . '.jpg', false);
        }
        return $id;
    }
}
