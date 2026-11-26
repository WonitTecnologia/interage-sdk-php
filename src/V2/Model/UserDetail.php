<?php

// Gerado por tools/gerar-modelos-v2 a partir do SDK Go. NÃO EDITE.

declare(strict_types=1);

namespace WonitTecnologia\Interage\V2\Model;

use WonitTecnologia\Interage\V2\Internal\Data;

/**
 * UserDetail é o detalhe do usuário (GET .../users/{id}): os campos da lista e, em cada canal,
 * as filas.
 */
final class UserDetail
{
    /**
     * @param string $id
     * @param string $name
     * @param string $email
     * @param string|null $extension
     * @param UserChannelStateDetail|null $chat Estado nas filas de chat, com as filas. null sem a licença de Multicanais.
     * @param UserChannelStateDetail|null $voice Estado nas filas dinâmicas de voz, com as filas. null sem a licença de telefonia.
     */
    public function __construct(
        public readonly string $id,
        public readonly string $name,
        public readonly string $email,
        public readonly ?string $extension = null,
        public readonly ?UserChannelStateDetail $chat = null,
        public readonly ?UserChannelStateDetail $voice = null,
    ) {
    }

    /**
     * @internal Monta o modelo a partir da resposta da API.
     * @param array<mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            id: Data::string($data, 'id'),
            name: Data::string($data, 'name'),
            email: Data::string($data, 'email'),
            extension: Data::nullableString($data, 'extension'),
            chat: Data::nullableObject($data, 'chat', UserChannelStateDetail::fromArray(...)),
            voice: Data::nullableObject($data, 'voice', UserChannelStateDetail::fromArray(...)),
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
        $out['email'] = $this->email;
        $out['extension'] = $this->extension;
        $out['chat'] = $this->chat === null ? null : $this->chat->toArray();
        $out['voice'] = $this->voice === null ? null : $this->voice->toArray();
        return $out;
    }
}
