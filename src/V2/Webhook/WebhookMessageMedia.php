<?php

declare(strict_types=1);

namespace WonitTecnologia\Interage\V2\Webhook;

use WonitTecnologia\Interage\V2\Internal\Data;

/**
 * A mídia da mensagem mais o link para baixar (7 dias). Com downloadable e link null, o link não
 * pôde ser gerado: peça por conversations->fileLink().
 */
final class WebhookMessageMedia
{
    /** @param string|null $url Link original, quando a mídia foi enviada por link externo. */
    public function __construct(
        public readonly bool $downloadable,
        public readonly ?string $mime = null,
        public readonly ?string $fileName = null,
        public readonly ?string $url = null,
        public readonly ?string $link = null,
        public readonly ?\DateTimeImmutable $linkExpiresAt = null,
    ) {
    }

    /** @param array<mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            downloadable: Data::bool($data, 'downloadable'),
            mime: Data::nullableString($data, 'mime'),
            fileName: Data::nullableString($data, 'file_name'),
            url: Data::nullableString($data, 'url'),
            link: Data::nullableString($data, 'link'),
            linkExpiresAt: Data::nullableDate($data, 'link_expires_at'),
        );
    }
}
