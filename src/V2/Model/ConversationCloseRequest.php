<?php

// Gerado por tools/gerar-modelos-v2 a partir do SDK Go. NÃO EDITE.

declare(strict_types=1);

namespace WonitTecnologia\Interage\V2\Model;

use WonitTecnologia\Interage\V2\Internal\Data;

/**
 * ConversationCloseRequest é o corpo opcional do close.
 */
final class ConversationCloseRequest
{
    /**
     * @param string|null $classification Classificação do atendimento, uma das opções da fila. Obrigatória se a fila exigir.
     */
    public function __construct(
        public readonly ?string $classification = null,
    ) {
    }

    /**
     * @internal Monta o modelo a partir da resposta da API.
     * @param array<mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            classification: Data::nullableString($data, 'classification'),
        );
    }

    /**
     * O objeto no formato JSON da API (campo ausente não vai).
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $out = [];
        $out['classification'] = $this->classification;
        return $out;
    }
}
