<?php

// Gerado por tools/gerar-modelos-v2 a partir do SDK Go. NÃO EDITE.

declare(strict_types=1);

namespace WonitTecnologia\Interage\V2\Model;

use WonitTecnologia\Interage\V2\Internal\Data;

/**
 * ContactBatchRequest documenta o corpo do POST /contacts/batch.
 */
final class ContactBatchRequest
{
    /**
     * @param string|null $collisionPolicy CollisionPolicy: o que fazer quando uma identidade do item já está em outro contato. ignore (padrão) mantém os dados do contato (etiquetas e grupos são acrescentados); overwrite sobrescreve os campos enviados e mescla custom_info por chave; update_empty preenche só os campos vazios. As duas últimas também acrescentam as identidades novas. Valores: ignore, overwrite, update_empty.
     * @param list<ContactCreate>|null $contacts 1 a 500
     */
    public function __construct(
        public readonly ?string $collisionPolicy = null,
        public readonly ?array $contacts = null,
    ) {
    }

    /**
     * @internal Monta o modelo a partir da resposta da API.
     * @param array<mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            collisionPolicy: Data::nullableString($data, 'collision_policy'),
            contacts: Data::list($data, 'contacts', ContactCreate::fromArray(...)),
        );
    }

    /**
     * O objeto no formato JSON da API (campo ausente não vai).
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $out = [];
        if (!Data::empty($this->collisionPolicy)) {
            $out['collision_policy'] = $this->collisionPolicy;
        }
        $out['contacts'] = $this->contacts === null ? null : array_map(static fn (ContactCreate $i): array => $i->toArray(), $this->contacts);
        return $out;
    }
}
