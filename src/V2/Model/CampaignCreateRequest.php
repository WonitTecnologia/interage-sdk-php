<?php

// Gerado por tools/gerar-modelos-v2 a partir do SDK Go. NÃO EDITE.

declare(strict_types=1);

namespace WonitTecnologia\Interage\V2\Model;

use WonitTecnologia\Interage\V2\Internal\Data;

/**
 * CampaignCreateRequest é a criação: os contatos vêm em contacts ou de group_ids.
 */
final class CampaignCreateRequest
{
    /**
     * @param CampaignCreateRequestTemplate $template
     * @param string $name
     * @param string|null $description
     * @param string $instanceId id da instância de WhatsApp (GET /instances).
     * @param string|null $startAt Início do disparo, ISO 8601 com fuso. Com auto_start, a campanha começa sozinha nessa hora.
     * @param string|null $endAt Limite do disparo, depois de start_at. Vazio = até concluir.
     * @param bool|null $autoStart
     * @param list<CampaignContactInput>|null $contacts Quem recebe: até 10.000 contatos, cada um com os valores do template. Use contacts ou group_ids.
     * @param list<int>|null $groupIds Grupos de contatos já cadastrados (ids de grupo, os de GET /contacts), no lugar de contacts. Até 20.
     * @param CampaignReply|null $reply
     * @param CampaignSettings|null $settings
     */
    public function __construct(
        public readonly CampaignCreateRequestTemplate $template,
        public readonly string $name = '',
        public readonly ?string $description = null,
        public readonly string $instanceId = '',
        public readonly ?string $startAt = null,
        public readonly ?string $endAt = null,
        public readonly ?bool $autoStart = null,
        public readonly ?array $contacts = null,
        public readonly ?array $groupIds = null,
        public readonly ?CampaignReply $reply = null,
        public readonly ?CampaignSettings $settings = null,
    ) {
    }

    /**
     * @internal Monta o modelo a partir da resposta da API.
     * @param array<mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            template: CampaignCreateRequestTemplate::fromArray(Data::object($data, 'template')),
            name: Data::string($data, 'name'),
            description: Data::nullableString($data, 'description'),
            instanceId: Data::string($data, 'instance_id'),
            startAt: Data::nullableString($data, 'start_at'),
            endAt: Data::nullableString($data, 'end_at'),
            autoStart: Data::nullableBool($data, 'auto_start'),
            contacts: Data::list($data, 'contacts', CampaignContactInput::fromArray(...)),
            groupIds: Data::list($data, 'group_ids'),
            reply: Data::nullableObject($data, 'reply', CampaignReply::fromArray(...)),
            settings: Data::nullableObject($data, 'settings', CampaignSettings::fromArray(...)),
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
        $out['description'] = $this->description;
        $out['instance_id'] = $this->instanceId;
        $out['template'] = $this->template->toArray();
        $out['start_at'] = $this->startAt;
        $out['end_at'] = $this->endAt;
        $out['auto_start'] = $this->autoStart;
        $out['contacts'] = $this->contacts === null ? null : array_map(static fn (CampaignContactInput $i): array => $i->toArray(), $this->contacts);
        $out['group_ids'] = $this->groupIds;
        $out['reply'] = $this->reply === null ? null : $this->reply->toArray();
        $out['settings'] = $this->settings === null ? null : $this->settings->toArray();
        return $out;
    }
}
