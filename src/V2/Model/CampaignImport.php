<?php

// Gerado por tools/gerar-modelos-v2 a partir do SDK Go. NÃO EDITE.

declare(strict_types=1);

namespace WonitTecnologia\Interage\V2\Model;

use WonitTecnologia\Interage\V2\Internal\Data;

/**
 * CampaignImport é o processamento dos contatos.
 */
final class CampaignImport
{
    /**
     * @param string $source De onde vieram os contatos: contacts (a lista do pedido), groups (grupos de contatos), file (CSV) ou conditions — os dois últimos, de campanhas criadas no painel. Valores: contacts, groups, file, conditions.
     * @param string $status pending, processing, done ou failed. Valores: pending, processing, done, failed.
     * @param int $totalRows
     * @param int $processedRows
     * @param int $failedRows
     * @param list<CampaignRejectedContact> $rejected Contatos que ficaram de fora (telefone inválido, repetido...), até 1.000.
     * @param string|null $error
     */
    public function __construct(
        public readonly string $source,
        public readonly string $status,
        public readonly int $totalRows,
        public readonly int $processedRows,
        public readonly int $failedRows,
        public readonly array $rejected,
        public readonly ?string $error = null,
    ) {
    }

    /**
     * @internal Monta o modelo a partir da resposta da API.
     * @param array<mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            source: Data::string($data, 'source'),
            status: Data::string($data, 'status'),
            totalRows: Data::int($data, 'total_rows'),
            processedRows: Data::int($data, 'processed_rows'),
            failedRows: Data::int($data, 'failed_rows'),
            rejected: Data::list($data, 'rejected', CampaignRejectedContact::fromArray(...)),
            error: Data::nullableString($data, 'error'),
        );
    }

    /**
     * O objeto no formato JSON da API (campo ausente não vai).
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $out = [];
        $out['source'] = $this->source;
        $out['status'] = $this->status;
        $out['total_rows'] = $this->totalRows;
        $out['processed_rows'] = $this->processedRows;
        $out['failed_rows'] = $this->failedRows;
        $out['error'] = $this->error;
        $out['rejected'] = array_map(static fn (CampaignRejectedContact $i): array => $i->toArray(), $this->rejected);
        return $out;
    }
}
