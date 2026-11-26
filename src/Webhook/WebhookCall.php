<?php

declare(strict_types=1);

namespace WonitTecnologia\Interage\Webhook;

use WonitTecnologia\Interage\Internal\Data;

/**
 * Ligação do call.ended e do call.recording_available: o item de Telephony::listCallHistory()
 * sem unique_id e linked_id.
 */
final class WebhookCall
{
    public function __construct(
        public readonly string $callId,
        public readonly ?string $callerIdNum,
        public readonly ?string $callerIdName,
        public readonly ?string $calledNumber,
        public readonly ?string $destinationNum,
        public readonly ?string $didNumber,
        public readonly ?string $callType,
        public readonly ?string $routeType,
        public readonly ?string $trunkName,
        public readonly string $status,
        public readonly ?string $callResult,
        public readonly ?string $hangupCause,
        public readonly bool $isAbandoned,
        public readonly ?string $abandonReason,
        public readonly \DateTimeImmutable $startTime,
        public readonly ?\DateTimeImmutable $answerTime,
        public readonly ?\DateTimeImmutable $endTime,
        public readonly ?int $duration,
        public readonly ?int $billableSec,
        public readonly ?int $queueWaitTime,
        public readonly ?string $queueName,
        public readonly ?string $agentExtension,
        public readonly ?string $agentName,
        public readonly ?\DateTimeImmutable $agentAnsweredAt,
        public readonly ?bool $recordingEnabled,
        public readonly ?string $protocolNumber,
    ) {
    }

    /**
     * @internal
     * @param array<mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            Data::string($data, 'call_id'),
            Data::nullableString($data, 'caller_id_num'),
            Data::nullableString($data, 'caller_id_name'),
            Data::nullableString($data, 'called_number'),
            Data::nullableString($data, 'destination_num'),
            Data::nullableString($data, 'did_number'),
            Data::nullableString($data, 'call_type'),
            Data::nullableString($data, 'route_type'),
            Data::nullableString($data, 'trunk_name'),
            Data::string($data, 'status'),
            Data::nullableString($data, 'call_result'),
            Data::nullableString($data, 'hangup_cause'),
            Data::bool($data, 'is_abandoned'),
            Data::nullableString($data, 'abandon_reason'),
            Data::date($data, 'start_time'),
            Data::nullableDate($data, 'answer_time'),
            Data::nullableDate($data, 'end_time'),
            Data::nullableInt($data, 'duration'),
            Data::nullableInt($data, 'billable_sec'),
            Data::nullableInt($data, 'queue_wait_time'),
            Data::nullableString($data, 'queue_name'),
            Data::nullableString($data, 'agent_extension'),
            Data::nullableString($data, 'agent_name'),
            Data::nullableDate($data, 'agent_answered_at'),
            Data::nullableBool($data, 'recording_enabled'),
            Data::nullableString($data, 'protocol_number'),
        );
    }
}
