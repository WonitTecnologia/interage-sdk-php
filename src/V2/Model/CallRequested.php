<?php

// Gerado por tools/gerar-modelos-v2 a partir do SDK Go. NÃO EDITE.

declare(strict_types=1);

namespace WonitTecnologia\Interage\V2\Model;

use WonitTecnologia\Interage\V2\Internal\Data;

/**
 * CallRequested é a resposta do click to call. O nome no Swagger não pode ser "Call", que é a
 * ligação (LigacaoV2): com dois tipos "Call", o swag documentava um no lugar do outro.
 */
final class CallRequested
{
    /**
     * @param string $extension
     * @param string $destination os dígitos que serão discados
     * @param string $status Valores: dialing_extension.
     * @param \DateTimeImmutable $requestedAt no fuso do cliente
     */
    public function __construct(
        public readonly string $extension,
        public readonly string $destination,
        public readonly string $status,
        public readonly \DateTimeImmutable $requestedAt,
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
            destination: Data::string($data, 'destination'),
            status: Data::string($data, 'status'),
            requestedAt: Data::date($data, 'requested_at'),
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
        $out['destination'] = $this->destination;
        $out['status'] = $this->status;
        $out['requested_at'] = $this->requestedAt->format(\DATE_RFC3339);
        return $out;
    }
}
