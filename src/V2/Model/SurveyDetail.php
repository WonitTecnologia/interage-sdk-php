<?php

// Gerado por tools/gerar-modelos-v2 a partir do SDK Go. NÃO EDITE.

declare(strict_types=1);

namespace WonitTecnologia\Interage\V2\Model;

use WonitTecnologia\Interage\V2\Internal\Data;

/**
 * SurveyDetail é a pesquisa com os números do período.
 */
final class SurveyDetail
{
    /**
     * @param string $id
     * @param string $name
     * @param string $kind nps, csat, ces ou standard (nota simples) Valores: nps, csat, ces, standard.
     * @param string $type chat (enviada na conversa) ou voice (na URA, ao fim da ligação) Valores: chat, voice.
     * @param bool $active
     * @param SurveyScale $scale
     * @param \DateTimeImmutable $createdAt
     * @param \DateTimeImmutable $updatedAt
     * @param SurveyStats $stats
     * @param string|null $message Texto da pergunta: no chat, a mensagem enviada; na voz, o texto falado. null quando a pergunta da voz é um áudio gravado.
     * @param string|null $followUpQuestion Pergunta feita depois da nota (só no chat). null quando desligada.
     */
    public function __construct(
        public readonly string $id,
        public readonly string $name,
        public readonly string $kind,
        public readonly string $type,
        public readonly bool $active,
        public readonly SurveyScale $scale,
        public readonly \DateTimeImmutable $createdAt,
        public readonly \DateTimeImmutable $updatedAt,
        public readonly SurveyStats $stats,
        public readonly ?string $message = null,
        public readonly ?string $followUpQuestion = null,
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
            name: Data::string($data, 'name'),
            kind: Data::string($data, 'kind'),
            type: Data::string($data, 'type'),
            active: Data::bool($data, 'active'),
            scale: SurveyScale::fromArray(Data::object($data, 'scale')),
            createdAt: Data::date($data, 'created_at'),
            updatedAt: Data::date($data, 'updated_at'),
            stats: SurveyStats::fromArray(Data::object($data, 'stats')),
            message: Data::nullableString($data, 'message'),
            followUpQuestion: Data::nullableString($data, 'follow_up_question'),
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
        $out['name'] = $this->name;
        $out['kind'] = $this->kind;
        $out['type'] = $this->type;
        $out['active'] = $this->active;
        $out['scale'] = $this->scale->toArray();
        $out['message'] = $this->message;
        $out['follow_up_question'] = $this->followUpQuestion;
        $out['created_at'] = $this->createdAt->format(\DATE_RFC3339);
        $out['updated_at'] = $this->updatedAt->format(\DATE_RFC3339);
        $out['stats'] = $this->stats->toArray();
        return $out;
    }
}
