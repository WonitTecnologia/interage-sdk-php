<?php

// Gerado por tools/gerar-modelos-v2 a partir do SDK Go. NÃO EDITE.

declare(strict_types=1);

namespace WonitTecnologia\Interage\V2\Model;

use WonitTecnologia\Interage\V2\Internal\Data;

/**
 * Template é um template HSM na v2.
 */
final class Template
{
    /**
     * @param string $id
     * @param string $instanceId
     * @param string $name
     * @param string $language
     * @param string $category
     * @param string $type
     * @param string $status
     * @param string $content
     * @param int $paramsCount
     * @param \DateTimeImmutable $createdAt no fuso do cliente
     * @param \DateTimeImmutable $updatedAt no fuso do cliente
     * @param string|null $header
     * @param string|null $footer
     * @param string|null $mediaUrl
     */
    public function __construct(
        public readonly string $id,
        public readonly string $instanceId,
        public readonly string $name,
        public readonly string $language,
        public readonly string $category,
        public readonly string $type,
        public readonly string $status,
        public readonly string $content,
        public readonly int $paramsCount,
        public readonly \DateTimeImmutable $createdAt,
        public readonly \DateTimeImmutable $updatedAt,
        public readonly ?string $header = null,
        public readonly ?string $footer = null,
        public readonly ?string $mediaUrl = null,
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
            instanceId: Data::string($data, 'instance_id'),
            name: Data::string($data, 'name'),
            language: Data::string($data, 'language'),
            category: Data::string($data, 'category'),
            type: Data::string($data, 'type'),
            status: Data::string($data, 'status'),
            content: Data::string($data, 'content'),
            paramsCount: Data::int($data, 'params_count'),
            createdAt: Data::date($data, 'created_at'),
            updatedAt: Data::date($data, 'updated_at'),
            header: Data::nullableString($data, 'header'),
            footer: Data::nullableString($data, 'footer'),
            mediaUrl: Data::nullableString($data, 'media_url'),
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
        $out['instance_id'] = $this->instanceId;
        $out['name'] = $this->name;
        $out['language'] = $this->language;
        $out['category'] = $this->category;
        $out['type'] = $this->type;
        $out['status'] = $this->status;
        $out['content'] = $this->content;
        $out['header'] = $this->header;
        $out['footer'] = $this->footer;
        $out['media_url'] = $this->mediaUrl;
        $out['params_count'] = $this->paramsCount;
        $out['created_at'] = $this->createdAt->format(\DATE_RFC3339);
        $out['updated_at'] = $this->updatedAt->format(\DATE_RFC3339);
        return $out;
    }
}
