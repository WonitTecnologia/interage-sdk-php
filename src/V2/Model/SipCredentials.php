<?php

// Gerado por tools/gerar-modelos-v2 a partir do SDK Go. NÃO EDITE.

declare(strict_types=1);

namespace WonitTecnologia\Interage\V2\Model;

use WonitTecnologia\Interage\V2\Internal\Data;

/**
 * SipCredentials é o que o aparelho precisa para registrar. A senha só aparece na resposta de
 * criar e de gerar senha: não pode ser recuperada depois.
 */
final class SipCredentials
{
    /**
     * @param string $username
     * @param string $password
     * @param string $domain o domínio SIP (registrar)
     */
    public function __construct(
        public readonly string $username,
        public readonly string $password,
        public readonly string $domain,
    ) {
    }

    /**
     * @internal Monta o modelo a partir da resposta da API.
     * @param array<mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            username: Data::string($data, 'username'),
            password: Data::string($data, 'password'),
            domain: Data::string($data, 'domain'),
        );
    }

    /**
     * O objeto no formato JSON da API (campo ausente não vai).
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $out = [];
        $out['username'] = $this->username;
        $out['password'] = $this->password;
        $out['domain'] = $this->domain;
        return $out;
    }
}
