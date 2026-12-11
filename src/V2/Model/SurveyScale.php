<?php

// Gerado por tools/gerar-modelos-v2 a partir do SDK Go. NÃO EDITE.

declare(strict_types=1);

namespace WonitTecnologia\Interage\V2\Model;

use WonitTecnologia\Interage\V2\Internal\Data;

/**
 * SurveyScale é o intervalo das notas da pesquisa.
 */
final class SurveyScale
{
    /**
     * @param int $from
     * @param int $to
     */
    public function __construct(
        public readonly int $from,
        public readonly int $to,
    ) {
    }

    /**
     * @internal Monta o modelo a partir da resposta da API.
     * @param array<mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            from: Data::int($data, 'from'),
            to: Data::int($data, 'to'),
        );
    }

    /**
     * O objeto no formato JSON da API (campo ausente não vai).
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $out = [];
        $out['from'] = $this->from;
        $out['to'] = $this->to;
        return $out;
    }
}
