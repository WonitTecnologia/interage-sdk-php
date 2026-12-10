<?php

// Gerado por tools/gerar-modelos-v2 a partir do SDK Go. NÃO EDITE.

declare(strict_types=1);

namespace WonitTecnologia\Interage\V2\Model;

use WonitTecnologia\Interage\V2\Internal\Data;

/**
 * CampaignContactInput é um contato da campanha.
 */
final class CampaignContactInput
{
    /**
     * @param string $phone Telefone com DDI (55...).
     * @param string $name Nome do contato novo. Contato já cadastrado não é alterado.
     * @param string $email
     * @param list<string>|null $variables Valores do template para este contato, na ordem ({{1}}, {{2}}...). Em todos os contatos ou em nenhum; sem eles, valem template.params ou o mapeamento do template.
     */
    public function __construct(
        public readonly string $phone = '',
        public readonly string $name = '',
        public readonly string $email = '',
        public readonly ?array $variables = null,
    ) {
    }

    /**
     * @internal Monta o modelo a partir da resposta da API.
     * @param array<mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            phone: Data::string($data, 'phone'),
            name: Data::string($data, 'name'),
            email: Data::string($data, 'email'),
            variables: Data::list($data, 'variables'),
        );
    }

    /**
     * O objeto no formato JSON da API (campo ausente não vai).
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $out = [];
        $out['phone'] = $this->phone;
        $out['name'] = $this->name;
        $out['email'] = $this->email;
        $out['variables'] = $this->variables;
        return $out;
    }
}
