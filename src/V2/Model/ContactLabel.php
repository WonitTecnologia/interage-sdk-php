<?php

// Gerado por tools/gerar-modelos-v2 a partir do SDK Go. NÃO EDITE.

declare(strict_types=1);

namespace WonitTecnologia\Interage\V2\Model;

use WonitTecnologia\Interage\V2\Internal\Data;

/**
 * ContactLabel é uma etiqueta do contato, pelo número (o mesmo da gestão de etiquetas).
 */
final class ContactLabel
{
    /**
     * @param int $number
     * @param string $name
     */
    public function __construct(
        public readonly int $number,
        public readonly string $name,
    ) {
    }

    /**
     * @internal Monta o modelo a partir da resposta da API.
     * @param array<mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            number: Data::int($data, 'number'),
            name: Data::string($data, 'name'),
        );
    }

    /**
     * O objeto no formato JSON da API (campo ausente não vai).
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $out = [];
        $out['number'] = $this->number;
        $out['name'] = $this->name;
        return $out;
    }
}
