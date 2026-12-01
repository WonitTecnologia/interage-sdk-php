<?php

// Gerado por tools/gerar-modelos-v2 a partir do SDK Go. NÃO EDITE.

declare(strict_types=1);

namespace WonitTecnologia\Interage\V2\Model;

use WonitTecnologia\Interage\V2\Internal\Data;

/**
 * CallDetail é a ligação com as ofertas da fila, a linha do tempo e o estado da gravação. Os
 * campos do modelo (Call) vêm primeiro; recording troca o {enabled} pelo bloco completo.
 */
final class CallDetail
{
    /**
     * @param string $id
     * @param CallFrom $from
     * @param CallTo $to
     * @param bool $abandoned
     * @param \DateTimeImmutable $startedAt
     * @param int $durationSeconds
     * @param int $talkSeconds
     * @param CallRecordingDetail $recording
     * @param list<CallOffer> $offers
     * @param list<CallTimelineEvent> $timeline
     * @param string|null $protocol
     * @param string|null $direction Valores: inbound, outbound, internal.
     * @param string|null $did
     * @param string|null $trunk
     * @param string|null $route Valores: extension, queue, ivr, trunk, passthrough, whatsapp.
     * @param string|null $extension
     * @param CallQueue|null $queue
     * @param CallAgent|null $agent
     * @param string|null $result Valores: answered, no_answer, busy, failed, abandoned, ivr_ended, voicemail, unavailable, blocked.
     * @param string|null $hangupCause
     * @param string|null $abandonReason
     * @param \DateTimeImmutable|null $answeredAt
     * @param \DateTimeImmutable|null $endedAt
     */
    public function __construct(
        public readonly string $id,
        public readonly CallFrom $from,
        public readonly CallTo $to,
        public readonly bool $abandoned,
        public readonly \DateTimeImmutable $startedAt,
        public readonly int $durationSeconds,
        public readonly int $talkSeconds,
        public readonly CallRecordingDetail $recording,
        public readonly array $offers,
        public readonly array $timeline,
        public readonly ?string $protocol = null,
        public readonly ?string $direction = null,
        public readonly ?string $did = null,
        public readonly ?string $trunk = null,
        public readonly ?string $route = null,
        public readonly ?string $extension = null,
        public readonly ?CallQueue $queue = null,
        public readonly ?CallAgent $agent = null,
        public readonly ?string $result = null,
        public readonly ?string $hangupCause = null,
        public readonly ?string $abandonReason = null,
        public readonly ?\DateTimeImmutable $answeredAt = null,
        public readonly ?\DateTimeImmutable $endedAt = null,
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
            from: CallFrom::fromArray(Data::object($data, 'from')),
            to: CallTo::fromArray(Data::object($data, 'to')),
            abandoned: Data::bool($data, 'abandoned'),
            startedAt: Data::date($data, 'started_at'),
            durationSeconds: Data::int($data, 'duration_seconds'),
            talkSeconds: Data::int($data, 'talk_seconds'),
            recording: CallRecordingDetail::fromArray(Data::object($data, 'recording')),
            offers: Data::list($data, 'offers', CallOffer::fromArray(...)),
            timeline: Data::list($data, 'timeline', CallTimelineEvent::fromArray(...)),
            protocol: Data::nullableString($data, 'protocol'),
            direction: Data::nullableString($data, 'direction'),
            did: Data::nullableString($data, 'did'),
            trunk: Data::nullableString($data, 'trunk'),
            route: Data::nullableString($data, 'route'),
            extension: Data::nullableString($data, 'extension'),
            queue: Data::nullableObject($data, 'queue', CallQueue::fromArray(...)),
            agent: Data::nullableObject($data, 'agent', CallAgent::fromArray(...)),
            result: Data::nullableString($data, 'result'),
            hangupCause: Data::nullableString($data, 'hangup_cause'),
            abandonReason: Data::nullableString($data, 'abandon_reason'),
            answeredAt: Data::nullableDate($data, 'answered_at'),
            endedAt: Data::nullableDate($data, 'ended_at'),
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
        $out['protocol'] = $this->protocol;
        $out['direction'] = $this->direction;
        $out['from'] = $this->from->toArray();
        $out['to'] = $this->to->toArray();
        $out['did'] = $this->did;
        $out['trunk'] = $this->trunk;
        $out['route'] = $this->route;
        $out['extension'] = $this->extension;
        $out['queue'] = $this->queue === null ? null : $this->queue->toArray();
        $out['agent'] = $this->agent === null ? null : $this->agent->toArray();
        $out['result'] = $this->result;
        $out['hangup_cause'] = $this->hangupCause;
        $out['abandoned'] = $this->abandoned;
        $out['abandon_reason'] = $this->abandonReason;
        $out['started_at'] = $this->startedAt->format(\DATE_RFC3339);
        $out['answered_at'] = $this->answeredAt === null ? null : $this->answeredAt->format(\DATE_RFC3339);
        $out['ended_at'] = $this->endedAt === null ? null : $this->endedAt->format(\DATE_RFC3339);
        $out['duration_seconds'] = $this->durationSeconds;
        $out['talk_seconds'] = $this->talkSeconds;
        $out['recording'] = $this->recording->toArray();
        $out['offers'] = array_map(static fn (CallOffer $i): array => $i->toArray(), $this->offers);
        $out['timeline'] = array_map(static fn (CallTimelineEvent $i): array => $i->toArray(), $this->timeline);
        return $out;
    }
}
