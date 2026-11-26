<?php

// Gerado por tools/gerar-modelos-v2 a partir do SDK Go. NÃO EDITE.

declare(strict_types=1);

namespace WonitTecnologia\Interage\V2\Model;

use WonitTecnologia\Interage\V2\Internal\Data;

/**
 * ExtensionPasswordResponse é a resposta de POST /extensions/{number}/password.
 */
final class ExtensionPasswordResponse
{
    /**
     * @param SipCredentials $sipCredentials
     */
    public function __construct(
        public readonly SipCredentials $sipCredentials,
    ) {
    }

    /**
     * @internal Monta o modelo a partir da resposta da API.
     * @param array<mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            sipCredentials: SipCredentials::fromArray(Data::object($data, 'sip_credentials')),
        );
    }

    /**
     * O objeto no formato JSON da API (campo ausente não vai).
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $out = [];
        $out['sip_credentials'] = $this->sipCredentials->toArray();
        return $out;
    }
}
