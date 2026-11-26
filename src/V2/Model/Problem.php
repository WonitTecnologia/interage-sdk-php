<?php

// Gerado por tools/gerar-modelos-v2 a partir do SDK Go. NÃO EDITE.

declare(strict_types=1);

namespace WonitTecnologia\Interage\V2\Model;

use WonitTecnologia\Interage\V2\Internal\Data;

/**
 * Problem é o corpo de erro da v2: RFC 9457 (Problem Details), Content-Type
 * application/problem+json, sem "type" (vale about:blank: não há página por erro). code é o
 * que a integração trata; title e detail são para pessoas e podem mudar. Os membros de
 * extensão (action, module, retry_after_seconds, limit, current, user, token_version,
 * route_version) vêm no primeiro nível; errors só no VALIDATION_ERROR, um item por campo.
 */
final class Problem
{
    /**
     * @param string $title
     * @param int $status
     * @param string $detail
     * @param string $code
     * @param list<FieldError>|null $errors
     */
    public function __construct(
        public readonly string $title,
        public readonly int $status,
        public readonly string $detail,
        public readonly string $code,
        public readonly ?array $errors = null,
    ) {
    }

    /**
     * @internal Monta o modelo a partir da resposta da API.
     * @param array<mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            title: Data::string($data, 'title'),
            status: Data::int($data, 'status'),
            detail: Data::string($data, 'detail'),
            code: Data::string($data, 'code'),
            errors: Data::nullableList($data, 'errors', FieldError::fromArray(...)),
        );
    }

    /**
     * O objeto no formato JSON da API (campo ausente não vai).
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $out = [];
        $out['title'] = $this->title;
        $out['status'] = $this->status;
        $out['detail'] = $this->detail;
        $out['code'] = $this->code;
        if (!Data::empty($this->errors)) {
            $out['errors'] = $this->errors === null ? null : array_map(static fn (FieldError $i): array => $i->toArray(), $this->errors);
        }
        return $out;
    }
}
