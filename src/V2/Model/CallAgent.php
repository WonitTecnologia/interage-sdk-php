<?php

// Gerado por tools/gerar-modelos-v2 a partir do SDK Go. NÃO EDITE.

declare(strict_types=1);

namespace WonitTecnologia\Interage\V2\Model;

use WonitTecnologia\Interage\V2\Internal\Data;

/**
 * CallAgent é o ramal que atendeu. Na chamada em curso, quem está com ela agora (o que recebeu
 * a transferência); name é o nome cadastrado do ramal.
 */
final class CallAgent
{
    /**
     * @param string $extension
     * @param string|null $name
     * @param \DateTimeImmutable|null $answeredAt
     */
    public function __construct(
        public readonly string $extension,
        public readonly ?string $name = null,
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
            extension: Data::string($data, 'extension'),
            name: Data::nullableString($data, 'name'),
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
        $out['extension'] = $this->extension;
        $out['name'] = $this->name;
        $out['answered_at'] = $this->answeredAt === null ? null : $this->answeredAt->format(\DATE_RFC3339);
        return $out;
    }
}
