<?php

// Gerado por tools/gerar-modelos-v2 a partir do SDK Go. NÃO EDITE.

declare(strict_types=1);

namespace WonitTecnologia\Interage\V2\Model;

use WonitTecnologia\Interage\V2\Internal\Data;

/**
 * ContactIdentity é uma forma de contato (telefone, WhatsApp, username...).
 */
final class ContactIdentity
{
    /**
     * @param string $channel Valores: phone, whatsapp, telegram, instagram, facebook, sip. contatos antigos podem ter sms
     * @param string $idType Valores: phone, username, chat_id, handle, extension, profile_id.
     * @param string $idValue
     * @param bool $isPrimary
     */
    public function __construct(
        public readonly string $channel,
        public readonly string $idType,
        public readonly string $idValue,
        public readonly bool $isPrimary,
    ) {
    }

    /**
     * @internal Monta o modelo a partir da resposta da API.
     * @param array<mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            channel: Data::string($data, 'channel'),
            idType: Data::string($data, 'id_type'),
            idValue: Data::string($data, 'id_value'),
            isPrimary: Data::bool($data, 'is_primary'),
        );
    }

    /**
     * O objeto no formato JSON da API (campo ausente não vai).
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $out = [];
        $out['channel'] = $this->channel;
        $out['id_type'] = $this->idType;
        $out['id_value'] = $this->idValue;
        $out['is_primary'] = $this->isPrimary;
        return $out;
    }
}
