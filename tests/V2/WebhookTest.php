<?php

declare(strict_types=1);

namespace WonitTecnologia\Interage\Tests\V2;

use PHPUnit\Framework\TestCase;
use WonitTecnologia\Interage\V2\Exception\WebhookSignatureException;
use WonitTecnologia\Interage\V2\Webhook\Webhook;

final class WebhookTest extends TestCase
{
    private const CORPO = '{"events":[{"id":"e1","type":"extension.status_changed","created_at":"2026-11-15T10:00:00-03:00",'
        . '"extension":{"number":"1010","name":"Recepção","status":"in_call","previous_status":"online","forwarding":{}}}]}';

    private static function assinar(string $segredo, int $t, string $corpo): string
    {
        return 'v1=' . hash_hmac('sha256', $t . '.' . $corpo, $segredo);
    }

    public function testAssinaturaValida(): void
    {
        $t = time();
        $lote = Webhook::parse('seg', 't=' . $t . ',' . self::assinar('seg', $t, self::CORPO), self::CORPO);
        $ev = $lote->events[0];
        self::assertSame(Webhook::EVENT_EXTENSION_STATUS_CHANGED, $ev->type);
        self::assertSame('online', $ev->extension?->previousStatus);
        self::assertSame('in_call', $ev->extension?->extension->status);
    }

    public function testTrocaDeSegredoAceitaQualquerV1(): void
    {
        $t = time();
        Webhook::verifySignature('novo', 't=' . $t . ',' . self::assinar('velho', $t, self::CORPO) . ',' . self::assinar('novo', $t, self::CORPO), self::CORPO);
        $this->addToAssertionCount(1);
    }

    public function testCorpoAlterado(): void
    {
        $t = time();
        $this->expectException(WebhookSignatureException::class);
        Webhook::verifySignature('seg', 't=' . $t . ',' . self::assinar('seg', $t, self::CORPO), self::CORPO . ' ');
    }

    public function testForaDaTolerancia(): void
    {
        $t = time() - 600;
        try {
            Webhook::verifySignature('seg', 't=' . $t . ',' . self::assinar('seg', $t, self::CORPO), self::CORPO);
            self::fail('sem exceção');
        } catch (WebhookSignatureException $e) {
            self::assertTrue($e->expired);
        }
        Webhook::verifySignature('seg', 't=' . $t . ',' . self::assinar('seg', $t, self::CORPO), self::CORPO, -1);
    }

    public function testHeaderInvalido(): void
    {
        $this->expectException(WebhookSignatureException::class);
        Webhook::verifySignature('seg', 'lixo', self::CORPO);
    }
}
