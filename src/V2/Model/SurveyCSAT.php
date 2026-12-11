<?php

// Gerado por tools/gerar-modelos-v2 a partir do SDK Go. NÃO EDITE.

declare(strict_types=1);

namespace WonitTecnologia\Interage\V2\Model;

use WonitTecnologia\Interage\V2\Internal\Data;

/**
 * SurveyCSAT é a satisfação do período.
 */
final class SurveyCSAT
{
    /**
     * @param int $satisfied
     * @param int|null $score % das respostas nas duas notas mais altas da escala, de 0 a 100. null sem resposta.
     */
    public function __construct(
        public readonly int $satisfied,
        public readonly ?int $score = null,
    ) {
    }

    /**
     * @internal Monta o modelo a partir da resposta da API.
     * @param array<mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            satisfied: Data::int($data, 'satisfied'),
            score: Data::nullableInt($data, 'score'),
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
        $out['satisfied'] = $this->satisfied;
        return $out;
    }
}
