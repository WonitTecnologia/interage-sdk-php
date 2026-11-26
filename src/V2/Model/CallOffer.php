<?php

// Gerado por tools/gerar-modelos-v2 a partir do SDK Go. NÃO EDITE.

declare(strict_types=1);

namespace WonitTecnologia\Interage\V2\Model;

use WonitTecnologia\Interage\V2\Internal\Data;

/**
 * CallOffer é uma tentativa da fila de entregar a ligação a um ramal (queue_offers).
 * 
 * result: answered (o ramal atendeu — CONNECT no queue_log), no_answer (tocou e não atendeu
 * — RINGNOANSWER), canceled (o chamador desligou enquanto este ramal tocava — RINGCANCELED;
 * quando outro ramal atende, o Asterisk não grava evento para os demais). offered_at é quando o
 * ramal começou a tocar (nas ligações antigas, sem started_at, o fim do toque).
 */
final class CallOffer
{
    /**
     * @param string $extension
     * @param string $result Valores: answered, no_answer, canceled.
     * @param string|null $name
     * @param \DateTimeImmutable|null $offeredAt
     */
    public function __construct(
        public readonly string $extension,
        public readonly string $result,
        public readonly ?string $name = null,
        public readonly ?\DateTimeImmutable $offeredAt = null,
    ) {
    }

    /**
     * @internal Monta o modelo a partir da resposta da API.
     * @param array<mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            extension: Data::string($data, 'extension'),
            result: Data::string($data, 'result'),
            name: Data::nullableString($data, 'name'),
            offeredAt: Data::nullableDate($data, 'offered_at'),
        );
    }

    /**
     * O objeto no formato JSON da API (campo ausente não vai).
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $out = [];
        $out['extension'] = $this->extension;
        $out['name'] = $this->name;
        $out['offered_at'] = $this->offeredAt === null ? null : $this->offeredAt->format(\DATE_RFC3339);
        $out['result'] = $this->result;
        return $out;
    }
}
