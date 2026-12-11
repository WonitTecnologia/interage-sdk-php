<?php

// Gerado por tools/gerar-modelos-v2 a partir do SDK Go. NÃO EDITE.

declare(strict_types=1);

namespace WonitTecnologia\Interage\V2\Model;

use WonitTecnologia\Interage\V2\Internal\Data;

/**
 * SurveyResponseDetail é a resposta com o comentário.
 */
final class SurveyResponseDetail
{
    /**
     * @param string $id
     * @param SurveyResponseSurvey $survey
     * @param string $status sent (esperando a resposta), answered (com nota), expired (o prazo acabou) ou invalid (resposta fora da escala em todas as tentativas). Valores: sent, answered, expired, invalid.
     * @param SurveyResponseContact $contact
     * @param bool $hasComment O cliente respondeu à pergunta depois da nota (texto ou áudio). O comentário vem no detalhe (GET /surveys/responses/{id}).
     * @param \DateTimeImmutable $sentAt
     * @param int|null $score null sem resposta.
     * @param string|null $npsCategory Só nas pesquisas NPS com nota: promoter (9–10), passive (7–8) ou detractor (0–6). Valores: promoter, passive, detractor.
     * @param string|null $channel Canal da conversa (whatsapp, instagram, facebook, webchat…) ou voice na URA.
     * @param SurveyResponseConversation|null $conversation
     * @param SurveyResponseAgent|null $agent
     * @param SurveyResponseQueue|null $queue
     * @param \DateTimeImmutable|null $answeredAt
     * @param SurveyResponseComment|null $comment null quando o cliente não comentou.
     */
    public function __construct(
        public readonly string $id,
        public readonly SurveyResponseSurvey $survey,
        public readonly string $status,
        public readonly SurveyResponseContact $contact,
        public readonly bool $hasComment,
        public readonly \DateTimeImmutable $sentAt,
        public readonly ?int $score = null,
        public readonly ?string $npsCategory = null,
        public readonly ?string $channel = null,
        public readonly ?SurveyResponseConversation $conversation = null,
        public readonly ?SurveyResponseAgent $agent = null,
        public readonly ?SurveyResponseQueue $queue = null,
        public readonly ?\DateTimeImmutable $answeredAt = null,
        public readonly ?SurveyResponseComment $comment = null,
    ) {
    }

    /**
     * @internal Monta o modelo a partir da resposta da API.
     * @param array<mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            id: Data::string($data, 'id'),
            survey: SurveyResponseSurvey::fromArray(Data::object($data, 'survey')),
            status: Data::string($data, 'status'),
            contact: SurveyResponseContact::fromArray(Data::object($data, 'contact')),
            hasComment: Data::bool($data, 'has_comment'),
            sentAt: Data::date($data, 'sent_at'),
            score: Data::nullableInt($data, 'score'),
            npsCategory: Data::nullableString($data, 'nps_category'),
            channel: Data::nullableString($data, 'channel'),
            conversation: Data::nullableObject($data, 'conversation', SurveyResponseConversation::fromArray(...)),
            agent: Data::nullableObject($data, 'agent', SurveyResponseAgent::fromArray(...)),
            queue: Data::nullableObject($data, 'queue', SurveyResponseQueue::fromArray(...)),
            answeredAt: Data::nullableDate($data, 'answered_at'),
            comment: Data::nullableObject($data, 'comment', SurveyResponseComment::fromArray(...)),
        );
    }

    /**
     * O objeto no formato JSON da API (campo ausente não vai).
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $out = [];
        $out['id'] = $this->id;
        $out['survey'] = $this->survey->toArray();
        $out['status'] = $this->status;
        $out['score'] = $this->score;
        $out['nps_category'] = $this->npsCategory;
        $out['contact'] = $this->contact->toArray();
        $out['channel'] = $this->channel;
        $out['conversation'] = $this->conversation === null ? null : $this->conversation->toArray();
        $out['agent'] = $this->agent === null ? null : $this->agent->toArray();
        $out['queue'] = $this->queue === null ? null : $this->queue->toArray();
        $out['has_comment'] = $this->hasComment;
        $out['sent_at'] = $this->sentAt->format(\DATE_RFC3339);
        $out['answered_at'] = $this->answeredAt === null ? null : $this->answeredAt->format(\DATE_RFC3339);
        $out['comment'] = $this->comment === null ? null : $this->comment->toArray();
        return $out;
    }
}
