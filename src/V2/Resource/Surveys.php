<?php

declare(strict_types=1);

namespace WonitTecnologia\Interage\V2\Resource;

use WonitTecnologia\Interage\V2\Model\Survey;
use WonitTecnologia\Interage\V2\Model\SurveyDetail;
use WonitTecnologia\Interage\V2\Model\SurveyResponse;
use WonitTecnologia\Interage\V2\Model\SurveyResponseDetail;
use WonitTecnologia\Interage\V2\Page;

/**
 * Pesquisas de satisfação (/surveys) e as respostas (/surveys/responses).
 */
final class Surveys extends Resource
{
    /**
     * Uma página de pesquisas, em ordem de nome.
     *
     * @param string|null $kind   nps, csat, ces ou standard.
     * @param string|null $type   chat ou voice.
     * @param bool|null   $active Só as ativas (true) ou só as inativas (false); null = todas.
     * @param string|null $search Trecho do nome.
     * @return Page<Survey>
     */
    public function list(?string $kind = null, ?string $type = null, ?bool $active = null, ?string $search = null, ?int $pageSize = null, ?string $cursor = null): Page
    {
        return $this->lista('surveys.list', [
            'kind' => $kind, 'type' => $type, 'active' => $active, 'search' => $search,
            'page_size' => $pageSize, 'cursor' => $cursor,
        ], Survey::fromArray(...));
    }

    /** @return \Generator<int, Survey> */
    public function all(?string $kind = null, ?string $type = null, ?bool $active = null, ?string $search = null, ?int $pageSize = null): \Generator
    {
        return self::todas(fn (?string $c): Page => $this->list($kind, $type, $active, $search, $pageSize, $c));
    }

    /**
     * A pesquisa com os números do período (enviadas, respondidas, média, NPS, CSAT). Sem
     * período, os últimos 30 dias; só com um dos lados, 30 dias a partir dele (ou até ele). Até 12 meses.
     */
    public function get(string $id, ?\DateTimeInterface $from = null, ?\DateTimeInterface $to = null): SurveyDetail
    {
        return SurveyDetail::fromArray($this->obj($this->chamar('surveys.get', [$id], null, ['from' => $from, 'to' => $to])));
    }

    /**
     * Uma página de respostas, da mais recente para a mais antiga. from e to são obrigatórios
     * (até 3 meses; to é exclusivo).
     *
     * @param string|null $surveyId Pesquisa (surveys->list()).
     * @param string|null $kind     nps, csat, ces ou standard.
     * @param string|null $status   sent, answered, expired ou invalid.
     * @param int|null    $score    Nota exata.
     * @param int|null    $minScore Nota mínima.
     * @param int|null    $maxScore Nota máxima.
     * @param string|null $channel  whatsapp, instagram, facebook, webchat, voice…
     * @param string|null $phone    Trecho do telefone do contato.
     * @return Page<SurveyResponse>
     */
    public function listResponses(
        \DateTimeInterface $from,
        \DateTimeInterface $to,
        ?string $surveyId = null,
        ?string $kind = null,
        ?string $status = null,
        ?int $score = null,
        ?int $minScore = null,
        ?int $maxScore = null,
        ?string $channel = null,
        ?string $phone = null,
        ?int $pageSize = null,
        ?string $cursor = null,
    ): Page {
        return $this->lista('surveys.responses', [
            'from' => $from, 'to' => $to, 'survey_id' => $surveyId, 'kind' => $kind, 'status' => $status,
            'score' => $score, 'min_score' => $minScore, 'max_score' => $maxScore, 'channel' => $channel,
            'phone' => $phone, 'page_size' => $pageSize, 'cursor' => $cursor,
        ], SurveyResponse::fromArray(...));
    }

    /**
     * Todas as respostas do filtro, página a página.
     *
     * @return \Generator<int, SurveyResponse>
     */
    public function allResponses(
        \DateTimeInterface $from,
        \DateTimeInterface $to,
        ?string $surveyId = null,
        ?string $kind = null,
        ?string $status = null,
        ?int $score = null,
        ?int $minScore = null,
        ?int $maxScore = null,
        ?string $channel = null,
        ?string $phone = null,
        ?int $pageSize = null,
    ): \Generator {
        return self::todas(fn (?string $c): Page => $this->listResponses(
            $from, $to, $surveyId, $kind, $status, $score, $minScore, $maxScore, $channel, $phone, $pageSize, $c,
        ));
    }

    /** A resposta com o comentário (texto e link temporário de 24 h do áudio). */
    public function getResponse(string $id): SurveyResponseDetail
    {
        return SurveyResponseDetail::fromArray($this->obj($this->chamar('surveys.response', [$id])));
    }
}
