<?php

declare(strict_types=1);

namespace WonitTecnologia\Interage\V2\Resource;

use WonitTecnologia\Interage\V2\Model\Campaign;
use WonitTecnologia\Interage\V2\Model\CampaignContact;
use WonitTecnologia\Interage\V2\Model\CampaignCreateRequest;
use WonitTecnologia\Interage\V2\Internal\Routes;
use WonitTecnologia\Interage\V2\Model\CampaignDetail;
use WonitTecnologia\Interage\V2\Page;

/**
 * Campanhas de disparo (/campaigns): criar (grupos ou CSV), listar, iniciar, pausar, cancelar,
 * remover e resultado por contato.
 */
final class Campaigns extends Resource
{
    /**
     * Uma página de campanhas.
     *
     * @param string|null $status pending, processing, ready, scheduled, running, paused, completed, canceled ou failed.
     * @param string|null $search Nome ou id.
     * @param string|null $sort   Campo da ordenação: created_at (padrão, decrescente) ou name. Ao paginar, mantenha a mesma ordenação.
     * @param string|null $order  asc ou desc (null = a direção padrão da lista).
     * @return Page<Campaign>
     */
    public function list(?string $status = null, ?string $search = null, ?int $pageSize = null, ?string $cursor = null, ?string $sort = null, ?string $order = null): Page
    {
        return $this->lista('campaigns.list', ['status' => $status, 'search' => $search, 'page_size' => $pageSize, 'cursor' => $cursor, 'sort' => $sort, 'order' => $order], Campaign::fromArray(...));
    }

    /** @return \Generator<int, Campaign> */
    public function all(?string $status = null, ?string $search = null, ?int $pageSize = null, ?string $sort = null, ?string $order = null): \Generator
    {
        return self::todas(fn (?string $c): Page => $this->list($status, $search, $pageSize, $c, $sort, $order));
    }

    /** O detalhe da campanha. */
    public function get(string $id): CampaignDetail
    {
        return CampaignDetail::fromArray($this->obj($this->chamar('campaigns.get', [$id])));
    }

    /**
     * Cria a campanha com os contatos de grupos (groupIds).
     *
     * @param string|null $idempotencyKey Com a mesma chave, repetir a criação devolve a campanha
     *                                    já criada em vez de criar outra. Use uma chave por campanha
     *                                    (ex.: um uuid) e repita-a ao tentar de novo.
     */
    public function create(CampaignCreateRequest $in, ?string $idempotencyKey = null): CampaignDetail
    {
        return CampaignDetail::fromArray($this->obj($this->chamar('campaigns.create', [], $in->toArray(), [], self::chave($idempotencyKey))));
    }

    /**
     * Cria a campanha com os contatos de um CSV (até 20 MB e 200.000 linhas). collisionPolicy
     * é obrigatório e groupIds não vai.
     *
     * @param string $csv Conteúdo do CSV.
     */
    public function createFromCsv(CampaignCreateRequest $in, string $fileName, string $csv, ?string $idempotencyKey = null): CampaignDetail
    {
        $campanha = json_encode($in->toArray(), JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        $r = $this->http->multipart(Routes::get('campaigns.create')->path(), ['campaign' => $campanha], 'file', $fileName, $csv, 'text/csv', self::chave($idempotencyKey));
        return CampaignDetail::fromArray($this->obj($r));
    }

    /** Inicia o disparo. */
    public function start(string $id): CampaignDetail
    {
        return CampaignDetail::fromArray($this->obj($this->chamar('campaigns.start', [$id])));
    }

    /** Pausa o disparo. */
    public function pause(string $id): CampaignDetail
    {
        return CampaignDetail::fromArray($this->obj($this->chamar('campaigns.pause', [$id])));
    }

    /** Cancela a campanha (definitivo). */
    public function cancel(string $id): CampaignDetail
    {
        return CampaignDetail::fromArray($this->obj($this->chamar('campaigns.cancel', [$id])));
    }

    /** Remove a campanha. */
    public function delete(string $id): void
    {
        $this->chamar('campaigns.delete', [$id]);
    }

    /**
     * Uma página do resultado por contato (status, horários, erro, resposta).
     *
     * @param string|null $status pending, sent, delivered, read, replied, failed ou skipped.
     * @return Page<CampaignContact>
     */
    public function listContacts(string $id, ?string $status = null, ?int $pageSize = null, ?string $cursor = null): Page
    {
        return $this->lista('campaigns.contacts', ['status' => $status, 'page_size' => $pageSize, 'cursor' => $cursor], CampaignContact::fromArray(...), $id);
    }

    /** @return \Generator<int, CampaignContact> */
    public function allContacts(string $id, ?string $status = null, ?int $pageSize = null): \Generator
    {
        return self::todas(fn (?string $c): Page => $this->listContacts($id, $status, $pageSize, $c));
    }

    /** @return array<string, string> */
    private static function chave(?string $idempotencyKey): array
    {
        return $idempotencyKey !== null && $idempotencyKey !== '' ? ['Idempotency-Key' => $idempotencyKey] : [];
    }
}
