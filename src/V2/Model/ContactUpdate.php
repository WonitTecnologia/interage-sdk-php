<?php

// Gerado por tools/gerar-modelos-v2 a partir do SDK Go. NÃO EDITE.

declare(strict_types=1);

namespace WonitTecnologia\Interage\V2\Model;

use WonitTecnologia\Interage\V2\Absent;
use WonitTecnologia\Interage\V2\Internal\Data;

/**
 * ContactUpdate documenta o corpo do PATCH: campo ausente fica como está.
 */
final class ContactUpdate
{
    /**
     * @param string|null|Absent $name
     * @param string|null|Absent $cpf null ou "" limpa
     * @param string|null|Absent $email null ou "" limpa
     * @param string|null|Absent $company null ou "" limpa
     * @param array<string, string>|null|Absent $customInfo substitui o objeto inteiro; null limpa
     * @param bool|null|Absent $replaceName
     * @param list<ContactIdentityInput>|null|Absent $identities substitui a lista (ao menos uma)
     * @param list<int>|null|Absent $labels substitui a lista; [] ou null tira todas
     * @param list<int>|null|Absent $groups substitui a lista; [] ou null tira de todos
     */
    public function __construct(
        public readonly string|Absent|null $name = Absent::Field,
        public readonly string|Absent|null $cpf = Absent::Field,
        public readonly string|Absent|null $email = Absent::Field,
        public readonly string|Absent|null $company = Absent::Field,
        public readonly array|Absent|null $customInfo = Absent::Field,
        public readonly bool|Absent|null $replaceName = Absent::Field,
        public readonly array|Absent|null $identities = Absent::Field,
        public readonly array|Absent|null $labels = Absent::Field,
        public readonly array|Absent|null $groups = Absent::Field,
    ) {
    }

    /**
     * @internal Monta o modelo a partir da resposta da API.
     * @param array<mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            name: array_key_exists('name', $data) ? Data::nullableString($data, 'name') : Absent::Field,
            cpf: array_key_exists('cpf', $data) ? Data::nullableString($data, 'cpf') : Absent::Field,
            email: array_key_exists('email', $data) ? Data::nullableString($data, 'email') : Absent::Field,
            company: array_key_exists('company', $data) ? Data::nullableString($data, 'company') : Absent::Field,
            customInfo: array_key_exists('custom_info', $data) ? Data::nullableMap($data, 'custom_info') : Absent::Field,
            replaceName: array_key_exists('replace_name', $data) ? Data::nullableBool($data, 'replace_name') : Absent::Field,
            identities: array_key_exists('identities', $data) ? Data::nullableList($data, 'identities', ContactIdentityInput::fromArray(...)) : Absent::Field,
            labels: array_key_exists('labels', $data) ? Data::nullableList($data, 'labels') : Absent::Field,
            groups: array_key_exists('groups', $data) ? Data::nullableList($data, 'groups') : Absent::Field,
        );
    }

    /**
     * O objeto no formato JSON da API (campo ausente não vai).
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $out = [];
        if (!$this->name instanceof Absent) {
            $out['name'] = $this->name;
        }
        if (!$this->cpf instanceof Absent) {
            $out['cpf'] = $this->cpf;
        }
        if (!$this->email instanceof Absent) {
            $out['email'] = $this->email;
        }
        if (!$this->company instanceof Absent) {
            $out['company'] = $this->company;
        }
        if (!$this->customInfo instanceof Absent) {
            $out['custom_info'] = $this->customInfo === null ? null : (object) $this->customInfo;
        }
        if (!$this->replaceName instanceof Absent) {
            $out['replace_name'] = $this->replaceName;
        }
        if (!$this->identities instanceof Absent) {
            $out['identities'] = $this->identities === null ? null : array_map(static fn (ContactIdentityInput $i): array => $i->toArray(), $this->identities);
        }
        if (!$this->labels instanceof Absent) {
            $out['labels'] = $this->labels;
        }
        if (!$this->groups instanceof Absent) {
            $out['groups'] = $this->groups;
        }
        return $out;
    }
}
