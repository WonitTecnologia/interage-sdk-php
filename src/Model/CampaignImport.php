<?php

declare(strict_types=1);

namespace WonitTecnologia\Interage\Model;

use WonitTecnologia\Interage\Internal\Data;

/**
 * Resultado da importação do CSV de uma campanha (Campaign::$import).
 */
final class CampaignImport
{
    /**
     * @param string  $status       pending | processing | done | failed.
     * @param int     $totalRows    Linhas de dados do arquivo.
     * @param int     $failedRows   Linhas recusadas (telefone inválido, repetido no arquivo, linha mal formatada).
     * @param ?string $errorMessage Por que a importação inteira falhou.
     */
    public function __construct(
        public readonly string $fileName,
        public readonly string $status,
        public readonly int $totalRows,
        public readonly int $processedRows,
        public readonly int $failedRows,
        public readonly ?string $errorMessage,
    ) {
    }

    /**
     * @internal Usado pelo SDK para montar o modelo a partir da resposta da API.
     * @param array<mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            Data::string($data, 'file_name'),
            Data::string($data, 'status'),
            Data::int($data, 'total_rows'),
            Data::int($data, 'processed_rows'),
            Data::int($data, 'failed_rows'),
            Data::nullableString($data, 'error_message'),
        );
    }
}
