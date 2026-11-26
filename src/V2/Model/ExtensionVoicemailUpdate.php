<?php

// Gerado por tools/gerar-modelos-v2 a partir do SDK Go. NÃO EDITE.

declare(strict_types=1);

namespace WonitTecnologia\Interage\V2\Model;

use WonitTecnologia\Interage\V2\Absent;
use WonitTecnologia\Interage\V2\Internal\Data;

/**
 * PedidoCaixaPostal: voicemail do PATCH/POST.
 */
final class ExtensionVoicemailUpdate
{
    /**
     * @param string|null|Absent $extension
     * @param list<string>|null|Absent $emails
     * @param bool|null|Absent $missedCallNotice
     */
    public function __construct(
        public readonly string|Absent|null $extension = Absent::Field,
        public readonly array|Absent|null $emails = Absent::Field,
        public readonly bool|Absent|null $missedCallNotice = Absent::Field,
    ) {
    }

    /**
     * @internal Monta o modelo a partir da resposta da API.
     * @param array<mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            extension: array_key_exists('extension', $data) ? Data::nullableString($data, 'extension') : Absent::Field,
            emails: array_key_exists('emails', $data) ? Data::nullableList($data, 'emails') : Absent::Field,
            missedCallNotice: array_key_exists('missed_call_notice', $data) ? Data::nullableBool($data, 'missed_call_notice') : Absent::Field,
        );
    }

    /**
     * O objeto no formato JSON da API (campo ausente não vai).
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $out = [];
        if (!$this->extension instanceof Absent) {
            $out['extension'] = $this->extension;
        }
        if (!$this->emails instanceof Absent) {
            $out['emails'] = $this->emails;
        }
        if (!$this->missedCallNotice instanceof Absent) {
            $out['missed_call_notice'] = $this->missedCallNotice;
        }
        return $out;
    }
}
