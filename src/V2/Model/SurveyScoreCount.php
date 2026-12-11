<?php

// Gerado por tools/gerar-modelos-v2 a partir do SDK Go. NÃO EDITE.

declare(strict_types=1);

namespace WonitTecnologia\Interage\V2\Model;

use WonitTecnologia\Interage\V2\Internal\Data;

/**
 * SurveyScoreCount é quantas respostas tiveram a nota.
 */
final class SurveyScoreCount
{
    /**
     * @param int $score
     * @param int $count
     */
    public function __construct(
        public readonly int $score,
        public readonly int $count,
    ) {
    }

    /**
     * @internal Monta o modelo a partir da resposta da API.
     * @param array<mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            score: Data::int($data, 'score'),
            count: Data::int($data, 'count'),
        );
    }

    /**
     * O objeto no formato JSON da API (campo ausente não vai).
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $out = [];
        $out['score'] = $this->score;
        $out['count'] = $this->count;
        return $out;
    }
}
