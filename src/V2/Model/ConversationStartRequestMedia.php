<?php

// Gerado por tools/gerar-modelos-v2 a partir do SDK Go. NÃO EDITE.

declare(strict_types=1);

namespace WonitTecnologia\Interage\V2\Model;

use WonitTecnologia\Interage\V2\Internal\Data;

/**
 * ConversationStartRequestMedia é a mídia do header do template.
 */
final class ConversationStartRequestMedia
{
    /**
     * @param string $url Link http(s) do arquivo. Arquivo do armazenamento da Wonit só das conversas ou de mídia de template (outros arquivos, como gravações e exportações, são recusados) e vai ao provedor por um link que vence em 24 horas.
     * @param string $type Valores: image, video, document.
     * @param string $filename
     */
    public function __construct(
        public readonly string $url = '',
        public readonly string $type = '',
        public readonly string $filename = '',
    ) {
    }

    /**
     * @internal Monta o modelo a partir da resposta da API.
     * @param array<mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            url: Data::string($data, 'url'),
            type: Data::string($data, 'type'),
            filename: Data::string($data, 'filename'),
        );
    }

    /**
     * O objeto no formato JSON da API (campo ausente não vai).
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $out = [];
        $out['url'] = $this->url;
        $out['type'] = $this->type;
        $out['filename'] = $this->filename;
        return $out;
    }
}
