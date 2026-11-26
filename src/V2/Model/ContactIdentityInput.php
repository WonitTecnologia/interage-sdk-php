<?php

// Gerado por tools/gerar-modelos-v2 a partir do SDK Go. NÃO EDITE.

declare(strict_types=1);

namespace WonitTecnologia\Interage\V2\Model;

use WonitTecnologia\Interage\V2\Internal\Data;

/**
 * ContactIdentityInput é uma identidade do corpo. Canal e tipo aceitos: phone→phone;
 * whatsapp→phone|username; telegram→chat_id|username; instagram e
 * facebook→handle|profile_id; sip→extension.
 */
final class ContactIdentityInput
{
    /**
     * @param string $channel Valores: phone, whatsapp, telegram, instagram, facebook, sip.
     * @param string $idType Valores: phone, username, chat_id, handle, extension, profile_id.
     * @param string $idValue
     * @param bool|null $isPrimary Principal do canal: uma por canal. O canal sem nenhuma marcada fica com a primeira identidade dele.
     */
    public function __construct(
        public readonly string $channel = '',
        public readonly string $idType = '',
        public readonly string $idValue = '',
        public readonly ?bool $isPrimary = null,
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
            isPrimary: Data::nullableBool($data, 'is_primary'),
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
        if (!Data::empty($this->isPrimary)) {
            $out['is_primary'] = $this->isPrimary;
        }
        return $out;
    }
}
