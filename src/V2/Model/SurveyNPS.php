<?php

// Gerado por tools/gerar-modelos-v2 a partir do SDK Go. NÃO EDITE.

declare(strict_types=1);

namespace WonitTecnologia\Interage\V2\Model;

use WonitTecnologia\Interage\V2\Internal\Data;

/**
 * SurveyNPS é o Net Promoter Score do período.
 */
final class SurveyNPS
{
    /**
     * @param int $promoters
     * @param int $passives
     * @param int $detractors
     * @param int|null $score % de promotores menos % de detratores, de -100 a 100. null sem resposta.
     */
    public function __construct(
        public readonly int $promoters,
        public readonly int $passives,
        public readonly int $detractors,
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
            promoters: Data::int($data, 'promoters'),
            passives: Data::int($data, 'passives'),
            detractors: Data::int($data, 'detractors'),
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
        $out['promoters'] = $this->promoters;
        $out['passives'] = $this->passives;
        $out['detractors'] = $this->detractors;
        return $out;
    }
}
