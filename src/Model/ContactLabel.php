<?php

declare(strict_types=1);

namespace WonitTecnologia\Interage\Model;

use WonitTecnologia\Interage\Internal\Data;

/**
 * Etiqueta atribuída a um contato.
 */
final class ContactLabel
{
    /**
     * @param int $tenantSeq Número da etiqueta — o mesmo aceito em BatchContactItem::$labels.
     */
    public function __construct(
        public readonly int $tenantSeq,
        public readonly string $name,
    ) {
    }

    /**
     * @internal Usado pelo SDK para montar o modelo a partir da resposta da API.
     * @param array<mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(Data::int($data, 'tenant_seq'), Data::string($data, 'name'));
    }
}
