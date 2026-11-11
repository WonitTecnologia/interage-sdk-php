<?php

declare(strict_types=1);

namespace WonitTecnologia\Interage\Webhook;

use WonitTecnologia\Interage\Exception\UnexpectedResponseException;
use WonitTecnologia\Interage\Exception\WebhookSignatureException;

/**
 * Verificação da assinatura e leitura das entregas de webhook.
 *
 *     $corpo = file_get_contents('php://input');           // corpo BRUTO — não reserialize
 *     $lote = $cli->webhooks->parse($_SERVER['HTTP_X_INTERAGE_SIGNATURE'] ?? '', $corpo, $segredo);
 *     foreach ($lote->events as $evento) { ... }            // em ordem; deduplique por $evento->id
 */
final class Webhooks
{
    /** Header da assinatura: "t=<unix>,v1=<hex>"; durante a troca do segredo (24h), um segundo v1. */
    public const SIGNATURE_HEADER = 'X-Interage-Signature';
    /** Id de cada POST (não do evento) — muda a cada envio, igual ao Idempotency-Key. Deduplique por WebhookEvent::$id. */
    public const DELIVERY_HEADER = 'X-Interage-Delivery';
    /** Diferença máxima, em segundos, entre o t da assinatura e o relógio local. */
    public const DEFAULT_TOLERANCE = 300;

    /**
     * Confere a assinatura. Informe o segredo atual e, durante a troca, também o anterior:
     * basta um v1 conferir com algum deles. Comparação em tempo constante.
     *
     * @param string|list<string> $secrets
     * @throws WebhookSignatureException
     */
    public function verify(string $signatureHeader, string $body, string|array $secrets, int $tolerance = self::DEFAULT_TOLERANCE, ?int $now = null): void
    {
        $timestamp = null;
        $signatures = [];
        foreach (explode(',', $signatureHeader) as $part) {
            $pair = explode('=', trim($part), 2);
            if (count($pair) !== 2) {
                continue;
            }
            if ($pair[0] === 't') {
                $timestamp = $pair[1];
            } elseif ($pair[0] === 'v1') {
                $signatures[] = $pair[1];
            }
        }
        if ($timestamp === null || !ctype_digit($timestamp)) {
            throw new WebhookSignatureException('interage: assinatura do webhook sem timestamp válido');
        }
        if ($signatures === []) {
            throw new WebhookSignatureException('interage: assinatura do webhook sem v1');
        }
        $tolerance = $tolerance > 0 ? $tolerance : self::DEFAULT_TOLERANCE;
        if (abs(($now ?? time()) - (int) $timestamp) > $tolerance) {
            throw new WebhookSignatureException("interage: assinatura do webhook fora da tolerância de {$tolerance}s");
        }

        $ok = false;
        foreach ((array) $secrets as $secret) {
            if (!is_string($secret) || $secret === '') {
                continue;
            }
            $expected = hash_hmac('sha256', $timestamp . '.' . $body, $secret);
            foreach ($signatures as $signature) {
                // Sem sair no primeiro acerto: o tempo não depende de qual par conferiu.
                if (hash_equals($expected, strtolower($signature))) {
                    $ok = true;
                }
            }
        }
        if (!$ok) {
            throw new WebhookSignatureException('interage: nenhum v1 da assinatura confere com os segredos informados');
        }
    }

    /**
     * Versão booleana de verify().
     *
     * @param string|list<string> $secrets
     */
    public function isValid(string $signatureHeader, string $body, string|array $secrets, int $tolerance = self::DEFAULT_TOLERANCE, ?int $now = null): bool
    {
        try {
            $this->verify($signatureHeader, $body, $secrets, $tolerance, $now);
            return true;
        } catch (WebhookSignatureException) {
            return false;
        }
    }

    /**
     * Confere a assinatura e decodifica o corpo.
     *
     * @param string|list<string> $secrets
     * @throws WebhookSignatureException
     * @throws UnexpectedResponseException corpo que não é o lote esperado.
     */
    public function parse(string $signatureHeader, string $body, string|array $secrets, int $tolerance = self::DEFAULT_TOLERANCE): WebhookBatch
    {
        $this->verify($signatureHeader, $body, $secrets, $tolerance);
        return $this->decode($body);
    }

    /**
     * Decodifica o corpo SEM conferir a assinatura.
     *
     * @throws UnexpectedResponseException
     */
    public function decode(string $body): WebhookBatch
    {
        try {
            $data = json_decode($body, true, 512, JSON_THROW_ON_ERROR | JSON_BIGINT_AS_STRING);
        } catch (\JsonException $e) {
            throw new UnexpectedResponseException('interage: corpo do webhook não é JSON válido', 0, $e);
        }
        if (!is_array($data)) {
            throw new UnexpectedResponseException('interage: corpo do webhook em formato inesperado');
        }
        return WebhookBatch::fromArray($data);
    }
}
