<?php

// Gerado por tools/gerar-modelos-v2 a partir do SDK Go. NÃO EDITE.

declare(strict_types=1);

namespace WonitTecnologia\Interage\V2\Model;

use WonitTecnologia\Interage\V2\Internal\Data;

/**
 * Extension é o item de ramal da v2 (lista, detalhe e respostas dos PUT). Nunca leva senha SIP,
 * contexto, id interno do endpoint nem domínio.
 */
final class Extension
{
    /**
     * @param string $number
     * @param string $name
     * @param string $status Valores: offline, in_call, dnd, online.
     * @param bool $registered algum aparelho com registro SIP válido
     * @param bool $inCall
     * @param bool $dnd
     * @param ExtensionForwarding $forwarding
     * @param string|null $callerId só o número do callerid
     * @param ExtensionUser|null $user usuário vinculado ao ramal; null quando não há
     */
    public function __construct(
        public readonly string $number,
        public readonly string $name,
        public readonly string $status,
        public readonly bool $registered,
        public readonly bool $inCall,
        public readonly bool $dnd,
        public readonly ExtensionForwarding $forwarding,
        public readonly ?string $callerId = null,
        public readonly ?ExtensionUser $user = null,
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
            callerId: Data::nullableString($data, 'caller_id'),
            user: Data::nullableObject($data, 'user', ExtensionUser::fromArray(...)),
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
        return $out;
    }
}
