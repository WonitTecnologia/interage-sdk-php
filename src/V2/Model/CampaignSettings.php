<?php

// Gerado por tools/gerar-modelos-v2 a partir do SDK Go. NÃO EDITE.

declare(strict_types=1);

namespace WonitTecnologia\Interage\V2\Model;

use WonitTecnologia\Interage\V2\Internal\Data;

/**
 * CampaignSettings são as configurações de disparo.
 */
final class CampaignSettings
{
    /**
     * @param list<int> $dispatchDays Dias permitidos, de 0 (domingo) a 6 (sábado), no fuso do cliente. Vazio = todos.
     * @param list<CampaignDispatchPeriod> $dispatchPeriods Horários permitidos no fuso do cliente (até 3). Vazio = dia todo.
     * @param int|null $delayMs Intervalo entre envios, em ms (1 a 2000). null = padrão (500).
     * @param int|null $maxRetries Novas tentativas para envio com falha (0 a 10).
     * @param int|null $retryDelaySeconds Espera antes de nova tentativa, em segundos (1 a 86400).
     */
    public function __construct(
        public readonly array $dispatchDays,
        public readonly array $dispatchPeriods,
        public readonly ?int $delayMs = null,
        public readonly ?int $maxRetries = null,
        public readonly ?int $retryDelaySeconds = null,
    ) {
    }

    /**
     * @internal Monta o modelo a partir da resposta da API.
     * @param array<mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            dispatchDays: Data::list($data, 'dispatch_days'),
            dispatchPeriods: Data::list($data, 'dispatch_periods', CampaignDispatchPeriod::fromArray(...)),
            delayMs: Data::nullableInt($data, 'delay_ms'),
            maxRetries: Data::nullableInt($data, 'max_retries'),
            retryDelaySeconds: Data::nullableInt($data, 'retry_delay_seconds'),
        );
    }

    /**
     * O objeto no formato JSON da API (campo ausente não vai).
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $out = [];
        $out['delay_ms'] = $this->delayMs;
        $out['max_retries'] = $this->maxRetries;
        $out['retry_delay_seconds'] = $this->retryDelaySeconds;
        $out['dispatch_days'] = $this->dispatchDays;
        $out['dispatch_periods'] = array_map(static fn (CampaignDispatchPeriod $i): array => $i->toArray(), $this->dispatchPeriods);
        return $out;
    }
}
