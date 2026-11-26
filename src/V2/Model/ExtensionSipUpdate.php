<?php

// Gerado por tools/gerar-modelos-v2 a partir do SDK Go. NÃO EDITE.

declare(strict_types=1);

namespace WonitTecnologia\Interage\V2\Model;

use WonitTecnologia\Interage\V2\Absent;
use WonitTecnologia\Interage\V2\Internal\Data;

/**
 * PedidoSip: sip do PATCH/POST.
 */
final class ExtensionSipUpdate
{
    /**
     * @param string|null|Absent $transport Valores: udp, wss.
     * @param list<string>|null|Absent $codecs
     * @param string|null|Absent $dtmfMode Valores: rfc4733, rfc2833, inband, info, auto.
     * @param bool|null|Absent $directMedia
     * @param bool|null|Absent $iceSupport
     * @param bool|null|Absent $forceRport
     * @param bool|null|Absent $rewriteContact
     * @param bool|null|Absent $rtpSymmetric
     * @param int|null|Absent $rtpTimeout
     * @param ExtensionSessionTimersUpdate|null|Absent $sessionTimers
     */
    public function __construct(
        public readonly string|Absent|null $transport = Absent::Field,
        public readonly array|Absent|null $codecs = Absent::Field,
        public readonly string|Absent|null $dtmfMode = Absent::Field,
        public readonly bool|Absent|null $directMedia = Absent::Field,
        public readonly bool|Absent|null $iceSupport = Absent::Field,
        public readonly bool|Absent|null $forceRport = Absent::Field,
        public readonly bool|Absent|null $rewriteContact = Absent::Field,
        public readonly bool|Absent|null $rtpSymmetric = Absent::Field,
        public readonly int|Absent|null $rtpTimeout = Absent::Field,
        public readonly ExtensionSessionTimersUpdate|Absent|null $sessionTimers = Absent::Field,
    ) {
    }

    /**
     * @internal Monta o modelo a partir da resposta da API.
     * @param array<mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            transport: array_key_exists('transport', $data) ? Data::nullableString($data, 'transport') : Absent::Field,
            codecs: array_key_exists('codecs', $data) ? Data::nullableList($data, 'codecs') : Absent::Field,
            dtmfMode: array_key_exists('dtmf_mode', $data) ? Data::nullableString($data, 'dtmf_mode') : Absent::Field,
            directMedia: array_key_exists('direct_media', $data) ? Data::nullableBool($data, 'direct_media') : Absent::Field,
            iceSupport: array_key_exists('ice_support', $data) ? Data::nullableBool($data, 'ice_support') : Absent::Field,
            forceRport: array_key_exists('force_rport', $data) ? Data::nullableBool($data, 'force_rport') : Absent::Field,
            rewriteContact: array_key_exists('rewrite_contact', $data) ? Data::nullableBool($data, 'rewrite_contact') : Absent::Field,
            rtpSymmetric: array_key_exists('rtp_symmetric', $data) ? Data::nullableBool($data, 'rtp_symmetric') : Absent::Field,
            rtpTimeout: array_key_exists('rtp_timeout', $data) ? Data::nullableInt($data, 'rtp_timeout') : Absent::Field,
            sessionTimers: array_key_exists('session_timers', $data) ? Data::nullableObject($data, 'session_timers', ExtensionSessionTimersUpdate::fromArray(...)) : Absent::Field,
        );
    }

    /**
     * O objeto no formato JSON da API (campo ausente não vai).
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $out = [];
        if (!$this->transport instanceof Absent) {
            $out['transport'] = $this->transport;
        }
        if (!$this->codecs instanceof Absent) {
            $out['codecs'] = $this->codecs;
        }
        if (!$this->dtmfMode instanceof Absent) {
            $out['dtmf_mode'] = $this->dtmfMode;
        }
        if (!$this->directMedia instanceof Absent) {
            $out['direct_media'] = $this->directMedia;
        }
        if (!$this->iceSupport instanceof Absent) {
            $out['ice_support'] = $this->iceSupport;
        }
        if (!$this->forceRport instanceof Absent) {
            $out['force_rport'] = $this->forceRport;
        }
        if (!$this->rewriteContact instanceof Absent) {
            $out['rewrite_contact'] = $this->rewriteContact;
        }
        if (!$this->rtpSymmetric instanceof Absent) {
            $out['rtp_symmetric'] = $this->rtpSymmetric;
        }
        if (!$this->rtpTimeout instanceof Absent) {
            $out['rtp_timeout'] = $this->rtpTimeout;
        }
        if (!$this->sessionTimers instanceof Absent) {
            $out['session_timers'] = $this->sessionTimers === null ? null : $this->sessionTimers->toArray();
        }
        return $out;
    }
}
