<?php

// Gerado por tools/gerar-modelos-v2 a partir do SDK Go. NÃO EDITE.

declare(strict_types=1);

namespace WonitTecnologia\Interage\V2\Model;

use WonitTecnologia\Interage\V2\Internal\Data;

/**
 * ConversationContact é o contato da conversa.
 */
final class ConversationContact
{
    /**
     * @param string|null $id id do contato (GET /contacts/{id}). null nas raras conversas sem contato.
     * @param string|null $name
     * @param string|null $address Endereço do contato no canal da conversa: o número no WhatsApp, o id do perfil para a página no Instagram e no Facebook, o chat_id no Telegram, a sessão do visitante no webchat.
     */
    public function __construct(
        public readonly ?string $id = null,
        public readonly ?string $name = null,
        public readonly ?string $address = null,
    ) {
    }

    /**
     * @internal Monta o modelo a partir da resposta da API.
     * @param array<mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            id: Data::nullableString($data, 'id'),
            name: Data::nullableString($data, 'name'),
            address: Data::nullableString($data, 'address'),
        );
    }

    /**
     * O objeto no formato JSON da API (campo ausente não vai).
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $out = [];
        $out['id'] = $this->id;
        $out['name'] = $this->name;
        $out['address'] = $this->address;
        return $out;
    }
}
