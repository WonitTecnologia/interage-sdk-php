<?php

declare(strict_types=1);

namespace WonitTecnologia\Interage\V2\Resource;

use WonitTecnologia\Interage\V2\Model\ActiveCall;
use WonitTecnologia\Interage\V2\Model\Call;
use WonitTecnologia\Interage\V2\Model\CallDetail;
use WonitTecnologia\Interage\V2\Model\CallRequested;
use WonitTecnologia\Interage\V2\Model\RecordingLink;
use WonitTecnologia\Interage\V2\Page;

/**
 * Ligações (/calls): click to call, histórico, em curso, detalhe e link da gravação.
 */
final class Calls extends Resource
{
    /**
     * Uma página do histórico de ligações. from e to são obrigatórios (to é exclusivo).
     *
     * @param string|null $extension Ramal exato; com * no fim, prefixo (ex.: "10*").
     * @param string|null $direction inbound, outbound ou internal.
     * @param string|null $result    answered, no_answer, busy, failed, abandoned, ivr_ended, voicemail, unavailable ou blocked.
     * @param string|null $number    Trecho do número na origem ou no destino.
     * @return Page<Call>
     */
    public function list(
        \DateTimeInterface $from,
        \DateTimeInterface $to,
        ?string $extension = null,
        ?string $direction = null,
        ?string $result = null,
        ?string $number = null,
        ?int $pageSize = null,
        ?string $cursor = null,
    ): Page {
        return $this->lista('calls.list', [
            'from' => $from, 'to' => $to, 'extension' => $extension, 'direction' => $direction,
            'result' => $result, 'number' => $number, 'page_size' => $pageSize, 'cursor' => $cursor,
        ], Call::fromArray(...));
    }

    /**
     * Todo o histórico do filtro, página a página.
     *
     * @return \Generator<int, Call>
     */
    public function all(
        \DateTimeInterface $from,
        \DateTimeInterface $to,
        ?string $extension = null,
        ?string $direction = null,
        ?string $result = null,
        ?string $number = null,
        ?int $pageSize = null,
    ): \Generator {
        return self::todas(fn (?string $c): Page => $this->list($from, $to, $extension, $direction, $result, $number, $pageSize, $c));
    }

    /** O detalhe da ligação (com as ofertas da fila e a linha do tempo). */
    public function get(string $callId): CallDetail
    {
        return CallDetail::fromArray($this->obj($this->chamar('calls.get', [$callId])));
    }

    /**
     * Uma página das ligações em curso, da mais recente para a mais antiga. É uma foto do
     * momento: a que termina entre uma página e outra some, e a que começa depois da primeira
     * página só aparece numa nova consulta.
     *
     * @return Page<ActiveCall>
     */
    public function listActive(?int $pageSize = null, ?string $cursor = null): Page
    {
        return $this->lista('calls.active', ['page_size' => $pageSize, 'cursor' => $cursor], ActiveCall::fromArray(...));
    }

    /**
     * Todas as ligações em curso.
     *
     * @return \Generator<int, ActiveCall>
     */
    public function allActive(?int $pageSize = null): \Generator
    {
        return self::todas(fn (?string $c): Page => $this->listActive($pageSize, $c));
    }

    /** Click to call: toca o ramal e, ao atender, liga para o destino (202). */
    public function originate(string $extension, string $destination): CallRequested
    {
        return CallRequested::fromArray($this->obj($this->chamar('calls.originate', [], ['extension' => $extension, 'destination' => $destination])));
    }

    /** Gera o link temporário da gravação. expiresIn null usa o padrão da API (1 hora); o máximo é 7 dias (604800 s). */
    public function recordingLink(string $callId, ?int $expiresIn = null): RecordingLink
    {
        $corpo = $expiresIn !== null ? ['expires_in' => $expiresIn] : [];
        return RecordingLink::fromArray($this->obj($this->chamar('calls.recordingLink', [$callId], $corpo)));
    }
}
