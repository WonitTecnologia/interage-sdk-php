<?php

// Gerado por tools/gerar-modelos-v2 a partir do SDK Go. NÃO EDITE.

declare(strict_types=1);

namespace WonitTecnologia\Interage\V2\Model;

use WonitTecnologia\Interage\V2\Internal\Data;

/**
 * ExtensionVoicemail do ramal.
 */
final class ExtensionVoicemail
{
    /**
     * @param list<string> $emails
     * @param bool $missedCallNotice aviso por e-mail de ligação perdida (não atendida ou ocupado)
     * @param string|null $extension
     */
    public function __construct(
        public readonly array $emails,
        public readonly bool $missedCallNotice,
        public readonly ?string $extension = null,
    ) {
    }

    /**
     * @internal Monta o modelo a partir da resposta da API.
     * @param array<mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            emails: Data::list($data, 'emails'),
            missedCallNotice: Data::bool($data, 'missed_call_notice'),
            extension: Data::nullableString($data, 'extension'),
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
        $out['emails'] = $this->emails;
        $out['missed_call_notice'] = $this->missedCallNotice;
        return $out;
    }
}
