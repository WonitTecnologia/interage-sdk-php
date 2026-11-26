<?php

// Gerado por tools/gerar-modelos-v2 a partir do SDK Go. NÃO EDITE.

declare(strict_types=1);

namespace WonitTecnologia\Interage\V2\Model;

use WonitTecnologia\Interage\V2\Internal\Data;

/**
 * ContactCreate documenta o corpo do POST (e de cada item do lote).
 */
final class ContactCreate
{
    /**
     * @param string $name obrigatório, até 255 caracteres
     * @param string|null $cpf com ou sem pontuação; gravado só com os dígitos
     * @param string|null $email até 255 caracteres
     * @param string|null $company até 255 caracteres
     * @param array<string, string>|null $customInfo pela key do campo personalizado cadastrado (até 10 KB)
     * @param bool|null $replaceName o nome pode ser trocado pelo nome de perfil do canal
     * @param list<ContactIdentityInput>|null $identities ao menos uma, até 10
     * @param list<int>|null $labels números das etiquetas (até 20)
     * @param list<int>|null $groups ids dos grupos de contatos (até 20)
     */
    public function __construct(
        public readonly string $name = '',
        public readonly ?string $cpf = null,
        public readonly ?string $email = null,
        public readonly ?string $company = null,
        public readonly ?array $customInfo = null,
        public readonly ?bool $replaceName = null,
        public readonly ?array $identities = null,
        public readonly ?array $labels = null,
        public readonly ?array $groups = null,
    ) {
    }

    /**
     * @internal Monta o modelo a partir da resposta da API.
     * @param array<mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            name: Data::string($data, 'name'),
            cpf: Data::nullableString($data, 'cpf'),
            email: Data::nullableString($data, 'email'),
            company: Data::nullableString($data, 'company'),
            customInfo: Data::nullableMap($data, 'custom_info'),
            replaceName: Data::nullableBool($data, 'replace_name'),
            identities: Data::list($data, 'identities', ContactIdentityInput::fromArray(...)),
            labels: Data::nullableList($data, 'labels'),
            groups: Data::nullableList($data, 'groups'),
        );
    }

    /**
     * O objeto no formato JSON da API (campo ausente não vai).
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $out = [];
        $out['name'] = $this->name;
        if (!Data::empty($this->cpf)) {
            $out['cpf'] = $this->cpf;
        }
        if (!Data::empty($this->email)) {
            $out['email'] = $this->email;
        }
        if (!Data::empty($this->company)) {
            $out['company'] = $this->company;
        }
        if (!Data::empty($this->customInfo)) {
            $out['custom_info'] = $this->customInfo === null ? null : (object) $this->customInfo;
        }
        if (!Data::empty($this->replaceName)) {
            $out['replace_name'] = $this->replaceName;
        }
        $out['identities'] = $this->identities === null ? null : array_map(static fn (ContactIdentityInput $i): array => $i->toArray(), $this->identities);
        if (!Data::empty($this->labels)) {
            $out['labels'] = $this->labels;
        }
        if (!Data::empty($this->groups)) {
            $out['groups'] = $this->groups;
        }
        return $out;
    }
}
