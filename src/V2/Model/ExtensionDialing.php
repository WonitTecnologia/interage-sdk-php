<?php

// Gerado por tools/gerar-modelos-v2 a partir do SDK Go. NÃO EDITE.

declare(strict_types=1);

namespace WonitTecnologia\Interage\V2\Model;

use WonitTecnologia\Interage\V2\Internal\Data;

/**
 * Discagem: tipos de ligação externa liberados e a categoria de discagem.
 */
final class ExtensionDialing
{
    /**
     * @param bool $unrestricted true: disca qualquer tipo (allowed vazio)
     * @param list<string> $allowed
     * @param ExtensionDialCategory|null $category
     */
    public function __construct(
        public readonly bool $unrestricted,
        public readonly array $allowed,
        public readonly ?ExtensionDialCategory $category = null,
    ) {
    }

    /**
     * @internal Monta o modelo a partir da resposta da API.
     * @param array<mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            unrestricted: Data::bool($data, 'unrestricted'),
            allowed: Data::list($data, 'allowed'),
            category: Data::nullableObject($data, 'category', ExtensionDialCategory::fromArray(...)),
        );
    }

    /**
     * O objeto no formato JSON da API (campo ausente não vai).
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $out = [];
        $out['unrestricted'] = $this->unrestricted;
        $out['allowed'] = $this->allowed;
        $out['category'] = $this->category === null ? null : $this->category->toArray();
        return $out;
    }
}
