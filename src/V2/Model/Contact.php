<?php

// Gerado por tools/gerar-modelos-v2 a partir do SDK Go. NÃO EDITE.

declare(strict_types=1);

namespace WonitTecnologia\Interage\V2\Model;

use WonitTecnologia\Interage\V2\Internal\Data;

/**
 * Contact é um contato da central do cliente.
 */
final class Contact
{
    /**
     * @param string $id
     * @param string $name
     * @param array<string, mixed> $customInfo campos personalizados, pela key do campo
     * @param bool $replaceName o nome pode ser trocado pelo nome de perfil do canal
     * @param list<ContactIdentity> $identities
     * @param list<ContactLabel> $labels
     * @param list<ContactGroup> $groups
     * @param \DateTimeImmutable $createdAt no fuso do cliente
     * @param \DateTimeImmutable $updatedAt no fuso do cliente
     * @param string|null $cpf só dígitos (cadastros antigos pela tela podem ter pontuação)
     * @param string|null $email
     * @param string|null $company
     */
    public function __construct(
        public readonly string $id,
        public readonly string $name,
        public readonly array $customInfo,
        public readonly bool $replaceName,
        public readonly array $identities,
        public readonly array $labels,
        public readonly array $groups,
        public readonly \DateTimeImmutable $createdAt,
        public readonly \DateTimeImmutable $updatedAt,
        public readonly ?string $cpf = null,
        public readonly ?string $email = null,
        public readonly ?string $company = null,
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
            customInfo: Data::map($data, 'custom_info'),
            replaceName: Data::bool($data, 'replace_name'),
            identities: Data::list($data, 'identities', ContactIdentity::fromArray(...)),
            labels: Data::list($data, 'labels', ContactLabel::fromArray(...)),
            groups: Data::list($data, 'groups', ContactGroup::fromArray(...)),
            createdAt: Data::date($data, 'created_at'),
            updatedAt: Data::date($data, 'updated_at'),
            cpf: Data::nullableString($data, 'cpf'),
            email: Data::nullableString($data, 'email'),
            company: Data::nullableString($data, 'company'),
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
        $out['cpf'] = $this->cpf;
        $out['email'] = $this->email;
        $out['company'] = $this->company;
        $out['custom_info'] = (object) $this->customInfo;
        $out['replace_name'] = $this->replaceName;
        $out['identities'] = array_map(static fn (ContactIdentity $i): array => $i->toArray(), $this->identities);
        $out['labels'] = array_map(static fn (ContactLabel $i): array => $i->toArray(), $this->labels);
        $out['groups'] = array_map(static fn (ContactGroup $i): array => $i->toArray(), $this->groups);
        $out['created_at'] = $this->createdAt->format(\DATE_RFC3339);
        $out['updated_at'] = $this->updatedAt->format(\DATE_RFC3339);
        return $out;
    }
}
