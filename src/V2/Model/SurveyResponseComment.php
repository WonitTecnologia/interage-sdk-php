<?php

// Gerado por tools/gerar-modelos-v2 a partir do SDK Go. NÃO EDITE.

declare(strict_types=1);

namespace WonitTecnologia\Interage\V2\Model;

use WonitTecnologia\Interage\V2\Internal\Data;

/**
 * SurveyResponseComment é a resposta à pergunta depois da nota.
 */
final class SurveyResponseComment
{
    /**
     * @param bool $hasAudio
     * @param string|null $question
     * @param string|null $text Texto do cliente, ou a transcrição do áudio quando foi transcrito no painel.
     * @param string|null $audioUrl Link temporário do áudio (24 horas). null sem áudio ou com o áudio removido pela retenção.
     * @param \DateTimeImmutable|null $audioExpiresAt
     */
    public function __construct(
        public readonly bool $hasAudio,
        public readonly ?string $question = null,
        public readonly ?string $text = null,
        public readonly ?string $audioUrl = null,
        public readonly ?\DateTimeImmutable $audioExpiresAt = null,
    ) {
    }

    /**
     * @internal Monta o modelo a partir da resposta da API.
     * @param array<mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            hasAudio: Data::bool($data, 'has_audio'),
            question: Data::nullableString($data, 'question'),
            text: Data::nullableString($data, 'text'),
            audioUrl: Data::nullableString($data, 'audio_url'),
            audioExpiresAt: Data::nullableDate($data, 'audio_expires_at'),
        );
    }

    /**
     * O objeto no formato JSON da API (campo ausente não vai).
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $out = [];
        $out['question'] = $this->question;
        $out['text'] = $this->text;
        $out['has_audio'] = $this->hasAudio;
        $out['audio_url'] = $this->audioUrl;
        $out['audio_expires_at'] = $this->audioExpiresAt === null ? null : $this->audioExpiresAt->format(\DATE_RFC3339);
        return $out;
    }
}
