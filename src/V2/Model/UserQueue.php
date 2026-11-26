<?php

// Gerado por tools/gerar-modelos-v2 a partir do SDK Go. NÃO EDITE.

declare(strict_types=1);

namespace WonitTecnologia\Interage\V2\Model;

use WonitTecnologia\Interage\V2\Internal\Data;

/**
 * UserQueue é uma fila dinâmica do usuário.
 */
final class UserQueue
{
    /**
     * @param string $id
     * @param string $name
     * @param bool $loggedIn
     */
    public function __construct(
        public readonly string $id,
        public readonly string $name,
        public readonly bool $loggedIn,
    ) {
    }

    /**
     * @internal Monta o modelo a partir da resposta da API.
     * @param array<mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            id: Data::string($data, 'id'),
            name: Data::string($data, 'name'),
            loggedIn: Data::bool($data, 'logged_in'),
        );
    }

    /**
     * O objeto no formato JSON da API (campo ausente não vai).
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $out = [];
        $out['id'] = $this->id;
        $out['name'] = $this->name;
        $out['logged_in'] = $this->loggedIn;
        return $out;
    }
}
