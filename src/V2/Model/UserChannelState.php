<?php

// Gerado por tools/gerar-modelos-v2 a partir do SDK Go. NÃO EDITE.

declare(strict_types=1);

namespace WonitTecnologia\Interage\V2\Model;

use WonitTecnologia\Interage\V2\Internal\Data;

/**
 * UserChannelState é o estado do usuário nas filas de um canal.
 */
final class UserChannelState
{
    /**
     * @param string $status online = logado em alguma fila do canal (no chat, também com a plataforma aberta, no navegador ou no app); paused = online com pausa; offline = o resto. Valores: online, paused, offline.
     * @param string|null $pauseReason
     * @param \DateTimeImmutable|null $loggedInAt
     * @param \DateTimeImmutable|null $pausedAt
     */
    public function __construct(
        public readonly string $status,
        public readonly ?string $pauseReason = null,
        public readonly ?\DateTimeImmutable $loggedInAt = null,
        public readonly ?\DateTimeImmutable $pausedAt = null,
    ) {
    }

    /**
     * @internal Monta o modelo a partir da resposta da API.
     * @param array<mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            status: Data::string($data, 'status'),
            pauseReason: Data::nullableString($data, 'pause_reason'),
            loggedInAt: Data::nullableDate($data, 'logged_in_at'),
            pausedAt: Data::nullableDate($data, 'paused_at'),
        );
    }

    /**
     * O objeto no formato JSON da API (campo ausente não vai).
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $out = [];
        $out['status'] = $this->status;
        $out['pause_reason'] = $this->pauseReason;
        $out['logged_in_at'] = $this->loggedInAt === null ? null : $this->loggedInAt->format(\DATE_RFC3339);
        $out['paused_at'] = $this->pausedAt === null ? null : $this->pausedAt->format(\DATE_RFC3339);
        return $out;
    }
}
