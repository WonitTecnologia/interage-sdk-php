<?php

// Gerado por tools/gerar-modelos-v2 a partir do SDK Go. NÃO EDITE.

declare(strict_types=1);

namespace WonitTecnologia\Interage\V2\Model;

use WonitTecnologia\Interage\V2\Internal\Data;

/**
 * MessageTemplateRequestTemplate é o template do envio.
 */
final class MessageTemplateRequestTemplate
{
    /**
     * @param string $id id do template (GET /templates).
     * @param list<string>|null $params Valores das variáveis {{1}}, {{2}}… do corpo, em ordem. Toda variável precisa de valor.
     * @param MessageTemplateRequestMedia|null $media Mídia do header, só em template de imagem, vídeo ou documento. Sem ela, vale a mídia cadastrada no template.
     */
    public function __construct(
        public readonly string $id = '',
        public readonly ?array $params = null,
        public readonly ?MessageTemplateRequestMedia $media = null,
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
            params: Data::list($data, 'params'),
            media: Data::nullableObject($data, 'media', MessageTemplateRequestMedia::fromArray(...)),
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
        $out['params'] = $this->params;
        $out['media'] = $this->media === null ? null : $this->media->toArray();
        return $out;
    }
}
