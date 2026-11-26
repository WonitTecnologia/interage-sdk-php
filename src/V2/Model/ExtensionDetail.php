<?php

// Gerado por tools/gerar-modelos-v2 a partir do SDK Go. NÃO EDITE.

declare(strict_types=1);

namespace WonitTecnologia\Interage\V2\Model;

use WonitTecnologia\Interage\V2\Internal\Data;

/**
 * ExtensionDetail é o detalhe do ramal (GET .../extensions/{number} e respostas dos PUT): os
 * campos da lista e as configurações. Nunca leva senha/auth SIP, outbound_auth, aors, contexto,
 * outbound_proxy, id interno, domínio, nem os aparelhos registrados (contacts, user agent).
 */
final class ExtensionDetail
{
    /**
     * @param string $number
     * @param string $name
     * @param string $status Valores: offline, in_call, dnd, online.
     * @param bool $registered algum aparelho com registro SIP válido
     * @param bool $inCall
     * @param bool $dnd
     * @param ExtensionForwarding $forwarding
     * @param ExtensionCapabilities $capabilities
     * @param ExtensionDialing $dialing
     * @param ExtensionVoicemail $voicemail
     * @param list<ExtensionPickupGroup> $pickupGroups
     * @param list<ExtensionQueue> $queues Filas de voz em que o ramal é membro estático (fixo, sem login), em ordem de nome. As filas dinâmicas são do usuário: GET /users/{id}, voice.queues.
     * @param ExtensionSip $sip
     * @param string|null $callerId só o número do callerid
     * @param ExtensionUser|null $user usuário vinculado ao ramal; null quando não há
     * @param string|null $recording Valores: always, never. null: não configurado
     */
    public function __construct(
        public readonly string $number,
        public readonly string $name,
        public readonly string $status,
        public readonly bool $registered,
        public readonly bool $inCall,
        public readonly bool $dnd,
        public readonly ExtensionForwarding $forwarding,
        public readonly ExtensionCapabilities $capabilities,
        public readonly ExtensionDialing $dialing,
        public readonly ExtensionVoicemail $voicemail,
        public readonly array $pickupGroups,
        public readonly array $queues,
        public readonly ExtensionSip $sip,
        public readonly ?string $callerId = null,
        public readonly ?ExtensionUser $user = null,
        public readonly ?string $recording = null,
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
            name: Data::string($data, 'name'),
            status: Data::string($data, 'status'),
            registered: Data::bool($data, 'registered'),
            inCall: Data::bool($data, 'in_call'),
            dnd: Data::bool($data, 'dnd'),
            forwarding: ExtensionForwarding::fromArray(Data::object($data, 'forwarding')),
            capabilities: ExtensionCapabilities::fromArray(Data::object($data, 'capabilities')),
            dialing: ExtensionDialing::fromArray(Data::object($data, 'dialing')),
            voicemail: ExtensionVoicemail::fromArray(Data::object($data, 'voicemail')),
            pickupGroups: Data::list($data, 'pickup_groups', ExtensionPickupGroup::fromArray(...)),
            queues: Data::list($data, 'queues', ExtensionQueue::fromArray(...)),
            sip: ExtensionSip::fromArray(Data::object($data, 'sip')),
            callerId: Data::nullableString($data, 'caller_id'),
            user: Data::nullableObject($data, 'user', ExtensionUser::fromArray(...)),
            recording: Data::nullableString($data, 'recording'),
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
        $out['name'] = $this->name;
        $out['caller_id'] = $this->callerId;
        $out['status'] = $this->status;
        $out['registered'] = $this->registered;
        $out['in_call'] = $this->inCall;
        $out['dnd'] = $this->dnd;
        $out['forwarding'] = $this->forwarding->toArray();
        $out['user'] = $this->user === null ? null : $this->user->toArray();
        $out['capabilities'] = $this->capabilities->toArray();
        $out['dialing'] = $this->dialing->toArray();
        $out['recording'] = $this->recording;
        $out['voicemail'] = $this->voicemail->toArray();
        $out['pickup_groups'] = array_map(static fn (ExtensionPickupGroup $i): array => $i->toArray(), $this->pickupGroups);
        $out['queues'] = array_map(static fn (ExtensionQueue $i): array => $i->toArray(), $this->queues);
        $out['sip'] = $this->sip->toArray();
        return $out;
    }
}
