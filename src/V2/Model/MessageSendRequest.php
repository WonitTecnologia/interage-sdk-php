<?php

// Gerado por tools/gerar-modelos-v2 a partir do SDK Go. NÃO EDITE.

declare(strict_types=1);

namespace WonitTecnologia\Interage\V2\Model;

use WonitTecnologia\Interage\V2\Internal\Data;

/**
 * MessageSendRequest é o corpo do POST /conversations/{protocol}/messages.
 */
final class MessageSendRequest
{
    /**
     * @param string $type text, image, video, file, audio, sticker ou location. Valores: text, image, video, file, audio, sticker, location.
     * @param string $content Texto, em type text.
     * @param string $caption Legenda, em image, video e file.
     * @param MessageSendRequestMedia|null $media Mídia, em image, video, file, audio e sticker.
     * @param MessageSendRequestLocation|null $location Localização, em type location.
     */
    public function __construct(
        public readonly string $type = '',
        public readonly string $content = '',
        public readonly string $caption = '',
        public readonly ?MessageSendRequestMedia $media = null,
        public readonly ?MessageSendRequestLocation $location = null,
    ) {
    }

    /**
     * @internal Monta o modelo a partir da resposta da API.
     * @param array<mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            type: Data::string($data, 'type'),
            content: Data::string($data, 'content'),
            caption: Data::string($data, 'caption'),
            media: Data::nullableObject($data, 'media', MessageSendRequestMedia::fromArray(...)),
            location: Data::nullableObject($data, 'location', MessageSendRequestLocation::fromArray(...)),
        );
    }

    /**
     * O objeto no formato JSON da API (campo ausente não vai).
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $out = [];
        $out['type'] = $this->type;
        $out['content'] = $this->content;
        $out['caption'] = $this->caption;
        $out['media'] = $this->media === null ? null : $this->media->toArray();
        $out['location'] = $this->location === null ? null : $this->location->toArray();
        return $out;
    }
}
