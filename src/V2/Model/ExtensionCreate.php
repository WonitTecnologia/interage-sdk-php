<?php

// Gerado por tools/gerar-modelos-v2 a partir do SDK Go. NÃO EDITE.

declare(strict_types=1);

namespace WonitTecnologia\Interage\V2\Model;

use WonitTecnologia\Interage\V2\Absent;
use WonitTecnologia\Interage\V2\Internal\Data;

/**
 * ExtensionCreate documenta o corpo do POST: number e os blocos do PATCH.
 */
final class ExtensionCreate
{
    /**
     * @param string $number 2 a 4 dígitos, único no cliente
     * @param string|null|Absent $name
     * @param string|null|Absent $callerId
     * @param ExtensionCapabilitiesUpdate|null|Absent $capabilities
     * @param ExtensionDialingUpdate|null|Absent $dialing
     * @param string|null|Absent $recording Valores: always, never.
     * @param ExtensionVoicemailUpdate|null|Absent $voicemail
     * @param list<ExtensionPickupGroupRequest>|null|Absent $pickupGroups
     * @param ExtensionSipUpdate|null|Absent $sip
     */
    public function __construct(
        public readonly string $number = '',
        public readonly string|Absent|null $name = Absent::Field,
        public readonly string|Absent|null $callerId = Absent::Field,
        public readonly ExtensionCapabilitiesUpdate|Absent|null $capabilities = Absent::Field,
        public readonly ExtensionDialingUpdate|Absent|null $dialing = Absent::Field,
        public readonly string|Absent|null $recording = Absent::Field,
        public readonly ExtensionVoicemailUpdate|Absent|null $voicemail = Absent::Field,
        public readonly array|Absent|null $pickupGroups = Absent::Field,
        public readonly ExtensionSipUpdate|Absent|null $sip = Absent::Field,
    ) {
    }

    /**
     * @internal Monta o modelo a partir da resposta da API.
     * @param array<mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            number: Data::string($data, 'number'),
            name: array_key_exists('name', $data) ? Data::nullableString($data, 'name') : Absent::Field,
            callerId: array_key_exists('caller_id', $data) ? Data::nullableString($data, 'caller_id') : Absent::Field,
            capabilities: array_key_exists('capabilities', $data) ? Data::nullableObject($data, 'capabilities', ExtensionCapabilitiesUpdate::fromArray(...)) : Absent::Field,
            dialing: array_key_exists('dialing', $data) ? Data::nullableObject($data, 'dialing', ExtensionDialingUpdate::fromArray(...)) : Absent::Field,
            recording: array_key_exists('recording', $data) ? Data::nullableString($data, 'recording') : Absent::Field,
            voicemail: array_key_exists('voicemail', $data) ? Data::nullableObject($data, 'voicemail', ExtensionVoicemailUpdate::fromArray(...)) : Absent::Field,
            pickupGroups: array_key_exists('pickup_groups', $data) ? Data::nullableList($data, 'pickup_groups', ExtensionPickupGroupRequest::fromArray(...)) : Absent::Field,
            sip: array_key_exists('sip', $data) ? Data::nullableObject($data, 'sip', ExtensionSipUpdate::fromArray(...)) : Absent::Field,
        );
    }

    /**
     * O objeto no formato JSON da API (campo ausente não vai).
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $out = [];
        $out['number'] = $this->number;
        if (!$this->name instanceof Absent) {
            $out['name'] = $this->name;
        }
        if (!$this->callerId instanceof Absent) {
            $out['caller_id'] = $this->callerId;
        }
        if (!$this->capabilities instanceof Absent) {
            $out['capabilities'] = $this->capabilities === null ? null : $this->capabilities->toArray();
        }
        if (!$this->dialing instanceof Absent) {
            $out['dialing'] = $this->dialing === null ? null : $this->dialing->toArray();
        }
        if (!$this->recording instanceof Absent) {
            $out['recording'] = $this->recording;
        }
        if (!$this->voicemail instanceof Absent) {
            $out['voicemail'] = $this->voicemail === null ? null : $this->voicemail->toArray();
        }
        if (!$this->pickupGroups instanceof Absent) {
            $out['pickup_groups'] = $this->pickupGroups === null ? null : array_map(static fn (ExtensionPickupGroupRequest $i): array => $i->toArray(), $this->pickupGroups);
        }
        if (!$this->sip instanceof Absent) {
            $out['sip'] = $this->sip === null ? null : $this->sip->toArray();
        }
        return $out;
    }
}
