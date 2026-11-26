<?php

// Gerado por tools/gerar-modelos-v2 a partir do SDK Go. NÃO EDITE.

declare(strict_types=1);

namespace WonitTecnologia\Interage\V2\Model;

use WonitTecnologia\Interage\V2\Internal\Data;

/**
 * ActiveCall é a ligação em curso: o modelo sem ended_at, result, hangup_cause e abandono, com
 * a duração até agora.
 */
final class ActiveCall
{
    /**
     * @param string $id
     * @param CallFrom $from
     * @param CallTo $to
     * @param \DateTimeImmutable $startedAt
     * @param int $durationSeconds até agora
     * @param int $talkSeconds desde o atendimento, até agora
     * @param CallRecording $recording
     * @param string|null $protocol
     * @param string|null $direction Valores: inbound, outbound, internal.
     * @param string|null $did
     * @param string|null $trunk
     * @param string|null $route Valores: extension, queue, ivr, trunk, passthrough, whatsapp.
     * @param string|null $extension
     * @param CallQueue|null $queue
     * @param CallAgent|null $agent
     * @param \DateTimeImmutable|null $answeredAt
     */
    public function __construct(
        public readonly string $id,
        public readonly CallFrom $from,
        public readonly CallTo $to,
        public readonly \DateTimeImmutable $startedAt,
        public readonly int $durationSeconds,
        public readonly int $talkSeconds,
        public readonly CallRecording $recording,
        public readonly ?string $protocol = null,
        public readonly ?string $direction = null,
        public readonly ?string $did = null,
        public readonly ?string $trunk = null,
        public readonly ?string $route = null,
        public readonly ?string $extension = null,
        public readonly ?CallQueue $queue = null,
        public readonly ?CallAgent $agent = null,
        public readonly ?\DateTimeImmutable $answeredAt = null,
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
            startedAt: Data::date($data, 'started_at'),
            durationSeconds: Data::int($data, 'duration_seconds'),
            talkSeconds: Data::int($data, 'talk_seconds'),
            recording: CallRecording::fromArray(Data::object($data, 'recording')),
            protocol: Data::nullableString($data, 'protocol'),
            direction: Data::nullableString($data, 'direction'),
            did: Data::nullableString($data, 'did'),
            trunk: Data::nullableString($data, 'trunk'),
            route: Data::nullableString($data, 'route'),
            extension: Data::nullableString($data, 'extension'),
            queue: Data::nullableObject($data, 'queue', CallQueue::fromArray(...)),
            agent: Data::nullableObject($data, 'agent', CallAgent::fromArray(...)),
            answeredAt: Data::nullableDate($data, 'answered_at'),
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
        $out['started_at'] = $this->startedAt->format(\DATE_RFC3339);
        $out['answered_at'] = $this->answeredAt === null ? null : $this->answeredAt->format(\DATE_RFC3339);
        $out['duration_seconds'] = $this->durationSeconds;
        $out['talk_seconds'] = $this->talkSeconds;
        $out['recording'] = $this->recording->toArray();
        return $out;
    }
}
