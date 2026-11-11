<?php

declare(strict_types=1);

namespace WonitTecnologia\Interage\Model;

use WonitTecnologia\Interage\Internal\Data;

/**
 * Reação (emoji) a uma mensagem.
 */
final class MessageReaction
{
    /**
     * @param string $sentBy client | bot | ai_agent | agent | agent_coex.
     */
    public function __construct(
        public readonly string $emoji,
        public readonly string $sentBy,
    ) {
    }

    /**
     * @internal Usado pelo SDK para montar o modelo a partir da resposta da API.
     * @param array<mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(Data::string($data, 'emoji'), Data::string($data, 'sent_by'));
    }
}
