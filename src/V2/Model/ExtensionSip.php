<?php

// Gerado por tools/gerar-modelos-v2 a partir do SDK Go. NÃO EDITE.

declare(strict_types=1);

namespace WonitTecnologia\Interage\V2\Model;

use WonitTecnologia\Interage\V2\Internal\Data;

/**
 * ExtensionSip são os parâmetros SIP do ramal (sem credenciais).
 */
final class ExtensionSip
{
    /**
     * @param list<string> $codecs
     * @param ExtensionSessionTimers $sessionTimers
     * @param string|null $transport
     * @param string|null $dtmfMode
     * @param bool|null $directMedia
     * @param bool|null $iceSupport
     * @param bool|null $forceRport
     * @param bool|null $rewriteContact
     * @param bool|null $rtpSymmetric
     * @param int|null $rtpTimeout
     */
    public function __construct(
        public readonly array $codecs,
        public readonly ExtensionSessionTimers $sessionTimers,
        public readonly ?string $transport = null,
        public readonly ?string $dtmfMode = null,
        public readonly ?bool $directMedia = null,
        public readonly ?bool $iceSupport = null,
        public readonly ?bool $forceRport = null,
        public readonly ?bool $rewriteContact = null,
        public readonly ?bool $rtpSymmetric = null,
        public readonly ?int $rtpTimeout = null,
    ) {
    }

    /**
     * @internal Monta o modelo a partir da resposta da API.
     * @param array<mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            codecs: Data::list($data, 'codecs'),
            sessionTimers: ExtensionSessionTimers::fromArray(Data::object($data, 'session_timers')),
            transport: Data::nullableString($data, 'transport'),
            dtmfMode: Data::nullableString($data, 'dtmf_mode'),
            directMedia: Data::nullableBool($data, 'direct_media'),
            iceSupport: Data::nullableBool($data, 'ice_support'),
            forceRport: Data::nullableBool($data, 'force_rport'),
            rewriteContact: Data::nullableBool($data, 'rewrite_contact'),
            rtpSymmetric: Data::nullableBool($data, 'rtp_symmetric'),
            rtpTimeout: Data::nullableInt($data, 'rtp_timeout'),
        );
    }

    /**
     * O objeto no formato JSON da API (campo ausente não vai).
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $out = [];
        $out['transport'] = $this->transport;
        $out['codecs'] = $this->codecs;
        $out['dtmf_mode'] = $this->dtmfMode;
        $out['direct_media'] = $this->directMedia;
        $out['ice_support'] = $this->iceSupport;
        $out['force_rport'] = $this->forceRport;
        $out['rewrite_contact'] = $this->rewriteContact;
        $out['rtp_symmetric'] = $this->rtpSymmetric;
        $out['rtp_timeout'] = $this->rtpTimeout;
        $out['session_timers'] = $this->sessionTimers->toArray();
        return $out;
    }
}
