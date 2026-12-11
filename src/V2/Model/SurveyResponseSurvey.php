<?php

// Gerado por tools/gerar-modelos-v2 a partir do SDK Go. NÃO EDITE.

declare(strict_types=1);

namespace WonitTecnologia\Interage\V2\Model;

use WonitTecnologia\Interage\V2\Internal\Data;

/**
 * SurveyResponseSurvey é a pesquisa de uma resposta.
 */
final class SurveyResponseSurvey
{
    /**
     * @param string $id
     * @param string $name
     * @param string $kind Valores: nps, csat, ces, standard.
     * @param string $type Valores: chat, voice.
     * @param SurveyScale $scale
     */
    public function __construct(
        public readonly string $id,
        public readonly string $name,
        public readonly string $kind,
        public readonly string $type,
        public readonly SurveyScale $scale,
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
            kind: Data::string($data, 'kind'),
            type: Data::string($data, 'type'),
            scale: SurveyScale::fromArray(Data::object($data, 'scale')),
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
        $out['kind'] = $this->kind;
        $out['type'] = $this->type;
        $out['scale'] = $this->scale->toArray();
        return $out;
    }
}
