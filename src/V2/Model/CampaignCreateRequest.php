<?php

// Gerado por tools/gerar-modelos-v2 a partir do SDK Go. NÃO EDITE.

declare(strict_types=1);

namespace WonitTecnologia\Interage\V2\Model;

use WonitTecnologia\Interage\V2\Internal\Data;

/**
 * CampaignCreateRequest é a criação: JSON (contatos de grupos) ou a parte `campaign` do
 * multipart (contatos do CSV na parte `file`).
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
     * @param list<int>|null $groupIds Grupos de contatos (ids de grupo, os de GET /contacts), quando os contatos não vêm de CSV. Até 20.
     * @param string $collisionPolicy Com CSV, obrigatório: o que fazer com o contato que já existe — ignore (mantém), overwrite (sobrescreve nome, e-mail e empresa) ou update_empty (preenche só o vazio). Valores: ignore, overwrite, update_empty.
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
        public readonly ?array $groupIds = null,
        public readonly string $collisionPolicy = '',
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
            groupIds: Data::list($data, 'group_ids'),
            collisionPolicy: Data::string($data, 'collision_policy'),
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
        $out['group_ids'] = $this->groupIds;
        $out['collision_policy'] = $this->collisionPolicy;
        $out['reply'] = $this->reply === null ? null : $this->reply->toArray();
        $out['settings'] = $this->settings === null ? null : $this->settings->toArray();
        return $out;
    }
}
