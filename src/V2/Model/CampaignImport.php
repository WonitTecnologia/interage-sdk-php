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
     * @param string $fileName Nome do CSV, ou "Grupos de contatos: …" quando os contatos vieram de grupos.
     * @param string $status
     * @param int $totalRows
     * @param int $processedRows
     * @param int $failedRows
     * @param string|null $error
     */
    public function __construct(
        public readonly string $fileName,
        public readonly string $status,
        public readonly int $totalRows,
        public readonly int $processedRows,
        public readonly int $failedRows,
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
            fileName: Data::string($data, 'file_name'),
            status: Data::string($data, 'status'),
            totalRows: Data::int($data, 'total_rows'),
            processedRows: Data::int($data, 'processed_rows'),
            failedRows: Data::int($data, 'failed_rows'),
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
        $out['file_name'] = $this->fileName;
        $out['status'] = $this->status;
        $out['total_rows'] = $this->totalRows;
        $out['processed_rows'] = $this->processedRows;
        $out['failed_rows'] = $this->failedRows;
        $out['error'] = $this->error;
        return $out;
    }
}
