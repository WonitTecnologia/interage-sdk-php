<?php

// Gerado por tools/gerar-modelos-v2 a partir do SDK Go. NÃO EDITE.

declare(strict_types=1);

namespace WonitTecnologia\Interage\V2\Model;

use WonitTecnologia\Interage\V2\Internal\Data;

/**
 * CampaignDetail é o detalhe: os campos da lista, a importação dos contatos e o envio.
 */
final class CampaignDetail
{
    /**
     * @param string $id
     * @param string $name
     * @param string $status pending (importando os contatos), processing, ready (pronta para iniciar), scheduled, running, paused, completed, canceled ou failed. Valores: pending, processing, ready, scheduled, running, paused, completed, canceled, failed.
     * @param bool $autoStart
     * @param CampaignCounts $counts
     * @param CampaignReply $reply
     * @param \DateTimeImmutable $createdAt
     * @param \DateTimeImmutable $updatedAt
     * @param CampaignSettings $settings
     * @param string|null $description
     * @param string|null $instanceId
     * @param string|null $templateId
     * @param \DateTimeImmutable|null $startAt
     * @param \DateTimeImmutable|null $endAt
     * @param CampaignImport|null $import Importação dos contatos. null antes de começar.
     */
    public function __construct(
        public readonly string $id,
        public readonly string $name,
        public readonly string $status,
        public readonly bool $autoStart,
        public readonly CampaignCounts $counts,
        public readonly CampaignReply $reply,
        public readonly \DateTimeImmutable $createdAt,
        public readonly \DateTimeImmutable $updatedAt,
        public readonly CampaignSettings $settings,
        public readonly ?string $description = null,
        public readonly ?string $instanceId = null,
        public readonly ?string $templateId = null,
        public readonly ?\DateTimeImmutable $startAt = null,
        public readonly ?\DateTimeImmutable $endAt = null,
        public readonly ?CampaignImport $import = null,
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
            status: Data::string($data, 'status'),
            autoStart: Data::bool($data, 'auto_start'),
            counts: CampaignCounts::fromArray(Data::object($data, 'counts')),
            reply: CampaignReply::fromArray(Data::object($data, 'reply')),
            createdAt: Data::date($data, 'created_at'),
            updatedAt: Data::date($data, 'updated_at'),
            settings: CampaignSettings::fromArray(Data::object($data, 'settings')),
            description: Data::nullableString($data, 'description'),
            instanceId: Data::nullableString($data, 'instance_id'),
            templateId: Data::nullableString($data, 'template_id'),
            startAt: Data::nullableDate($data, 'start_at'),
            endAt: Data::nullableDate($data, 'end_at'),
            import: Data::nullableObject($data, 'import', CampaignImport::fromArray(...)),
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
        $out['description'] = $this->description;
        $out['status'] = $this->status;
        $out['instance_id'] = $this->instanceId;
        $out['template_id'] = $this->templateId;
        $out['auto_start'] = $this->autoStart;
        $out['start_at'] = $this->startAt === null ? null : $this->startAt->format(\DATE_RFC3339);
        $out['end_at'] = $this->endAt === null ? null : $this->endAt->format(\DATE_RFC3339);
        $out['counts'] = $this->counts->toArray();
        $out['reply'] = $this->reply->toArray();
        $out['created_at'] = $this->createdAt->format(\DATE_RFC3339);
        $out['updated_at'] = $this->updatedAt->format(\DATE_RFC3339);
        $out['import'] = $this->import === null ? null : $this->import->toArray();
        $out['settings'] = $this->settings->toArray();
        return $out;
    }
}
