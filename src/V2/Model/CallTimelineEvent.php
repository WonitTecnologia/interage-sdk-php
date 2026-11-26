<?php

// Gerado por tools/gerar-modelos-v2 a partir do SDK Go. NÃO EDITE.

declare(strict_types=1);

namespace WonitTecnologia\Interage\V2\Model;

use WonitTecnologia\Interage\V2\Internal\Data;

/**
 * CallTimelineEvent é um passo do caminho da ligação (call_path). details só traz o que o
 * cliente reconhece (números de ramal, nomes cadastrados); o que é interno do PABX fica fora.
 */
final class CallTimelineEvent
{
    /**
     * @param string $event
     * @param \DateTimeImmutable|null $at
     * @param array<string, string>|null $details
     */
    public function __construct(
        public readonly string $event,
        public readonly ?\DateTimeImmutable $at = null,
        public readonly ?array $details = null,
    ) {
    }

    /**
     * @internal Monta o modelo a partir da resposta da API.
     * @param array<mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            event: Data::string($data, 'event'),
            at: Data::nullableDate($data, 'at'),
            details: Data::nullableMap($data, 'details'),
        );
    }

    /**
     * O objeto no formato JSON da API (campo ausente não vai).
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $out = [];
        $out['event'] = $this->event;
        $out['at'] = $this->at === null ? null : $this->at->format(\DATE_RFC3339);
        if (!Data::empty($this->details)) {
            $out['details'] = $this->details === null ? null : (object) $this->details;
        }
        return $out;
    }
}
