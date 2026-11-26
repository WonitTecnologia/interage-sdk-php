<?php

// Gerado por tools/gerar-modelos-v2 a partir do SDK Go. NÃO EDITE.

declare(strict_types=1);

namespace WonitTecnologia\Interage\V2\Model;

use WonitTecnologia\Interage\V2\Absent;
use WonitTecnologia\Interage\V2\Internal\Data;

/**
 * PedidoDiscagem: dialing do PATCH/POST.
 */
final class ExtensionDialingUpdate
{
    /**
     * @param list<string>|null|Absent $allowed
     * @param int|null|Absent $categoryId
     */
    public function __construct(
        public readonly array|Absent|null $allowed = Absent::Field,
        public readonly int|Absent|null $categoryId = Absent::Field,
    ) {
    }

    /**
     * @internal Monta o modelo a partir da resposta da API.
     * @param array<mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            allowed: array_key_exists('allowed', $data) ? Data::nullableList($data, 'allowed') : Absent::Field,
            categoryId: array_key_exists('category_id', $data) ? Data::nullableInt($data, 'category_id') : Absent::Field,
        );
    }

    /**
     * O objeto no formato JSON da API (campo ausente não vai).
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $out = [];
        if (!$this->allowed instanceof Absent) {
            $out['allowed'] = $this->allowed;
        }
        if (!$this->categoryId instanceof Absent) {
            $out['category_id'] = $this->categoryId;
        }
        return $out;
    }
}
