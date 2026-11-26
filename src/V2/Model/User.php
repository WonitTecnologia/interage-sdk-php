<?php

// Gerado por tools/gerar-modelos-v2 a partir do SDK Go. NÃO EDITE.

declare(strict_types=1);

namespace WonitTecnologia\Interage\V2\Model;

use WonitTecnologia\Interage\V2\Internal\Data;

/**
 * User é um usuário do cliente na lista da v2: quem é e como está no chat e na voz.
 */
final class User
{
    /**
     * @param string $id
     * @param string $name
     * @param string $email
     * @param string|null $extension Número do ramal do usuário. null sem ramal ou sem a licença de telefonia.
     * @param UserChannelState|null $chat Estado nas filas de chat. null sem a licença de Multicanais.
     * @param UserChannelState|null $voice Estado nas filas dinâmicas de voz. null sem a licença de telefonia.
     */
    public function __construct(
        public readonly string $id,
        public readonly string $name,
        public readonly string $email,
        public readonly ?string $extension = null,
        public readonly ?UserChannelState $chat = null,
        public readonly ?UserChannelState $voice = null,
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
            chat: Data::nullableObject($data, 'chat', UserChannelState::fromArray(...)),
            voice: Data::nullableObject($data, 'voice', UserChannelState::fromArray(...)),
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
