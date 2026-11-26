<?php

// Gerado por tools/gerar-modelos-v2 a partir do SDK Go. NÃO EDITE.

declare(strict_types=1);

namespace WonitTecnologia\Interage\V2\Model;

use WonitTecnologia\Interage\V2\Internal\Data;

/**
 * MessageMedia é a mídia da mensagem.
 */
final class MessageMedia
{
    /**
     * @param bool $downloadable true: o arquivo está guardado; baixe pelo file-link.
     * @param string|null $mime
     * @param string|null $fileName
     * @param string|null $url Só quando a mídia foi enviada por link externo: o link original.
     */
    public function __construct(
        public readonly bool $downloadable,
        public readonly ?string $mime = null,
        public readonly ?string $fileName = null,
        public readonly ?string $url = null,
    ) {
    }

    /**
     * @internal Monta o modelo a partir da resposta da API.
     * @param array<mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            downloadable: Data::bool($data, 'downloadable'),
            mime: Data::nullableString($data, 'mime'),
            fileName: Data::nullableString($data, 'file_name'),
            url: Data::nullableString($data, 'url'),
        );
    }

    /**
     * O objeto no formato JSON da API (campo ausente não vai).
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $out = [];
        $out['mime'] = $this->mime;
        $out['file_name'] = $this->fileName;
        $out['downloadable'] = $this->downloadable;
        $out['url'] = $this->url;
        return $out;
    }
}
