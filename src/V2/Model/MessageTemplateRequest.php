<?php

// Gerado por tools/gerar-modelos-v2 a partir do SDK Go. NÃO EDITE.

declare(strict_types=1);

namespace WonitTecnologia\Interage\V2\Model;

use WonitTecnologia\Interage\V2\Internal\Data;

/**
 * MessageTemplateRequest é o corpo do POST /messages.
 */
final class MessageTemplateRequest
{
    /**
     * @param MessageTemplateRequestTemplate $template
     * @param string $instanceId id da instância de WhatsApp (GET /instances).
     * @param string $to Número de destino, com DDI (o nono dígito é ajustado como no painel).
     * @param string $contactName Nome do contato, usado se o número ainda não tem contato cadastrado.
     */
    public function __construct(
        public readonly MessageTemplateRequestTemplate $template,
        public readonly string $instanceId = '',
        public readonly string $to = '',
        public readonly string $contactName = '',
    ) {
    }

    /**
     * @internal Monta o modelo a partir da resposta da API.
     * @param array<mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            template: MessageTemplateRequestTemplate::fromArray(Data::object($data, 'template')),
            instanceId: Data::string($data, 'instance_id'),
            to: Data::string($data, 'to'),
            contactName: Data::string($data, 'contact_name'),
        );
    }

    /**
     * O objeto no formato JSON da API (campo ausente não vai).
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $out = [];
        $out['instance_id'] = $this->instanceId;
        $out['to'] = $this->to;
        $out['contact_name'] = $this->contactName;
        $out['template'] = $this->template->toArray();
        return $out;
    }
}
