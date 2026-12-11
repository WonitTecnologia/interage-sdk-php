<?php

// Gerado por tools/gerar-modelos-v2 a partir do SDK Go. NÃO EDITE.

declare(strict_types=1);

namespace WonitTecnologia\Interage\V2\Model;

use WonitTecnologia\Interage\V2\Internal\Data;

/**
 * SurveyStats são os números da pesquisa no período.
 */
final class SurveyStats
{
    /**
     * @param \DateTimeImmutable $from
     * @param \DateTimeImmutable $to
     * @param int $sent Envios no período (todas as situações).
     * @param int $answered Envios com nota.
     * @param int $waiting Sem nota, ainda esperando a resposta.
     * @param int $expired Sem nota, o prazo de resposta acabou.
     * @param int $invalid Sem nota, o cliente respondeu fora da escala em todas as tentativas.
     * @param float $responseRate % de respondidas sobre enviadas, com uma casa.
     * @param list<SurveyScoreCount> $distribution Quantas respostas teve cada nota da escala, da maior para a menor.
     * @param float|null $averageScore Média das notas, com duas casas. null sem resposta.
     * @param SurveyNPS|null $nps Só nas pesquisas NPS; null nas outras.
     * @param SurveyCSAT|null $csat Só nas pesquisas CSAT; null nas outras.
     */
    public function __construct(
        public readonly \DateTimeImmutable $from,
        public readonly \DateTimeImmutable $to,
        public readonly int $sent,
        public readonly int $answered,
        public readonly int $waiting,
        public readonly int $expired,
        public readonly int $invalid,
        public readonly float $responseRate,
        public readonly array $distribution,
        public readonly ?float $averageScore = null,
        public readonly ?SurveyNPS $nps = null,
        public readonly ?SurveyCSAT $csat = null,
    ) {
    }

    /**
     * @internal Monta o modelo a partir da resposta da API.
     * @param array<mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            from: Data::date($data, 'from'),
            to: Data::date($data, 'to'),
            sent: Data::int($data, 'sent'),
            answered: Data::int($data, 'answered'),
            waiting: Data::int($data, 'waiting'),
            expired: Data::int($data, 'expired'),
            invalid: Data::int($data, 'invalid'),
            responseRate: Data::float($data, 'response_rate'),
            distribution: Data::list($data, 'distribution', SurveyScoreCount::fromArray(...)),
            averageScore: Data::nullableFloat($data, 'average_score'),
            nps: Data::nullableObject($data, 'nps', SurveyNPS::fromArray(...)),
            csat: Data::nullableObject($data, 'csat', SurveyCSAT::fromArray(...)),
        );
    }

    /**
     * O objeto no formato JSON da API (campo ausente não vai).
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $out = [];
        $out['from'] = $this->from->format(\DATE_RFC3339);
        $out['to'] = $this->to->format(\DATE_RFC3339);
        $out['sent'] = $this->sent;
        $out['answered'] = $this->answered;
        $out['waiting'] = $this->waiting;
        $out['expired'] = $this->expired;
        $out['invalid'] = $this->invalid;
        $out['response_rate'] = $this->responseRate;
        $out['average_score'] = $this->averageScore;
        $out['distribution'] = array_map(static fn (SurveyScoreCount $i): array => $i->toArray(), $this->distribution);
        $out['nps'] = $this->nps === null ? null : $this->nps->toArray();
        $out['csat'] = $this->csat === null ? null : $this->csat->toArray();
        return $out;
    }
}
