<?php

declare(strict_types=1);

namespace WonitTecnologia\Interage\Tests;

use WonitTecnologia\Interage\Client;
use WonitTecnologia\Interage\Enum\CollisionPolicy;
use WonitTecnologia\Interage\Enum\ConversationStatus;
use WonitTecnologia\Interage\Exception\SendFailedException;
use WonitTecnologia\Interage\Exception\ServerException;
use WonitTecnologia\Interage\Exception\ServiceUnavailableException;
use WonitTecnologia\Interage\Exception\UnexpectedResponseException;
use WonitTecnologia\Interage\Exception\WebhookSignatureException;
use WonitTecnologia\Interage\Options;
use WonitTecnologia\Interage\Request\BatchContactItem;
use WonitTecnologia\Interage\Request\ContactIdentityInput;
use WonitTecnologia\Interage\Request\CreateCampaignRequest;
use WonitTecnologia\Interage\Request\OriginateCallRequest;
use WonitTecnologia\Interage\Request\SendMessageRequest;
use WonitTecnologia\Interage\Request\SendTemplateRequest;
use WonitTecnologia\Interage\Request\TransferConversationRequest;
use WonitTecnologia\Interage\ResponseInfo;
use WonitTecnologia\Interage\Tests\Support\FakeTransport;
use WonitTecnologia\Interage\Tests\Support\TestCase;
use WonitTecnologia\Interage\Webhook\WebhookEvent;

/**
 * Contrato da API pública posterior a 2026-10-30.
 */
final class ContratoTest extends TestCase
{
    public function testEnvioDeTemplateComFilaEIdempotencyKey(): void
    {
        $this->transport->respond(['message_id' => 'g1'], 200, ['Idempotency-Replayed' => 'true']);
        $r = $this->client->messages->sendTemplate(new SendTemplateRequest(
            to: '5511', templateId: 't', instanceId: 'i', assignedUserId: 'u', queueId: 7, idempotencyKey: 'envio-1',
        ));

        self::assertSame('envio-1', $this->transport->last()->headers['Idempotency-Key']);
        self::assertSame(7, $this->transport->lastJson()['queue_id']);
        self::assertArrayNotHasKey('idempotency_key', $this->transport->lastJson());
        self::assertTrue($r->replayed);
    }

    public function testEnvioSemIdempotencyKeyNaoMandaHeader(): void
    {
        $this->transport->respond(['internal_message_id' => 1]);
        $r = $this->client->messages->sendMessage(SendMessageRequest::text('p', 'oi'));
        self::assertArrayNotHasKey('Idempotency-Key', $this->transport->last()->headers);
        self::assertFalse($r->replayed);

        $this->transport->respond(['internal_message_id' => 1]);
        $this->client->messages->sendMessage(SendMessageRequest::location('p', 0.0, 0.0)->withIdempotencyKey('k'));
        self::assertSame('k', $this->transport->last()->headers['Idempotency-Key']);
        self::assertSame(0.0, (float) $this->transport->lastJson()['latitude']);
    }

    public function testCampanhaRepetidaRespondida200EhReplayed(): void
    {
        $this->transport->respond(['campaign_id' => 'c1', 'status' => 'pending'], 200);
        $r = $this->client->campaigns->create(new CreateCampaignRequest(
            'c', 'i', 't', CollisionPolicy::Ignore, 'a.csv', "phone\n1\n", idempotencyKey: 'camp-1',
        ));
        self::assertSame('camp-1', $this->transport->last()->headers['Idempotency-Key']);
        self::assertTrue($r->replayed);
    }

    public function testEncerrarComClassificacaoETransferirParaAgenteComFila(): void
    {
        $this->transport->respond(['id' => 1, 'status' => 'finished']);
        $this->client->omni->closeConversation('P-1', 'Resolvido');
        self::assertSame(['classification' => 'Resolvido'], $this->transport->lastJson());

        $this->transport->respond(['id' => 1, 'status' => 'finished']);
        $this->client->omni->closeConversation('P-1');
        self::assertNull($this->transport->last()->body);

        $this->transport->respond(['id' => 1, 'status' => 'attending', 'target_type' => 'user']);
        $this->client->omni->transferConversation('P-1', TransferConversationRequest::toUser('u1', 4));
        self::assertSame(['target_type' => 'user', 'queue_id' => 4, 'user_id' => 'u1'], $this->transport->lastJson());

        self::assertSame('coex', ConversationStatus::Coex->value);
    }

    public function testCpfVazioLimpaComOverwrite(): void
    {
        $item = new BatchContactItem('a', [ContactIdentityInput::phone('5511')], cpf: '');
        self::assertSame('', $item->toArray()['cpf']);
        $item = new BatchContactItem('a', [ContactIdentityInput::phone('5511')]);
        self::assertArrayNotHasKey('cpf', $item->toArray());
    }

    public function testModelosNovos(): void
    {
        $this->transport->respond([
            'id' => 'c1', 'name' => 'n', 'channel' => 'whatsapp', 'status' => 'failed', 'instance_id' => 'i1', 'auto_start' => true,
            'import' => ['file_name' => 'a.csv', 'status' => 'failed', 'total_rows' => 3, 'processed_rows' => 0, 'failed_rows' => 3, 'error_message' => 'sem coluna'],
            'created_at' => '2026-09-28T10:00:00Z', 'updated_at' => '2026-09-28T10:00:00Z',
        ]);
        $c = $this->client->campaigns->get('c1');
        self::assertSame('i1', $c->instanceId);
        self::assertTrue($c->autoStart);
        self::assertSame('sem coluna', $c->import?->errorMessage);
        self::assertNull($c->scheduledAt);

        $this->transport->respond([
            'id' => 'x', 'name' => 'n', 'labels' => [['tenant_seq' => 3, 'name' => 'VIP']],
            'created_at' => '2026-09-28T10:00:00Z', 'updated_at' => '2026-09-28T10:00:00Z',
        ]);
        $contato = $this->client->contacts->get('x');
        self::assertSame(3, $contato->labels[0]->tenantSeq);
        self::assertSame('', $contato->visibility);

        $this->transport->respond([
            'conversation' => ['id' => 7, 'status' => 'coex', 'created_at' => '2026-09-28T10:00:00Z'],
            'items' => [[
                'id' => 5, 'direction' => 'inbound', 'message_type' => 'file', 'status' => 'read', 'created_at' => '2026-09-28T10:00:01Z',
                'media_file_name' => 'a.pdf', 'edited' => true, 'removed_at' => '2026-09-28T10:05:00Z',
                'reactions' => [['emoji' => '👍', 'sent_by' => 'client']],
            ]],
        ]);
        $m = $this->client->omni->getConversationHistory('P-1')->items[0];
        self::assertSame('a.pdf', $m->mediaFileName);
        self::assertTrue($m->edited);
        self::assertNotNull($m->removedAt);
        self::assertSame('👍', $m->reactions[0]->emoji);
    }

    public function testEnvioRecusadoPeloProvedor(): void
    {
        $this->transport->respondRaw(502, '{"code":502,"status":"SEND_FAILED","message":"recusado","data":{"internal_message_id":42}}');
        try {
            $this->client->messages->sendMessage(SendMessageRequest::text('p', 'oi'));
            self::fail('esperava SendFailedException');
        } catch (SendFailedException $e) {
            self::assertInstanceOf(ServerException::class, $e);
            self::assertSame(42, $e->internalMessageId());
        }
    }

    public function testIndisponivelTrazRetryAfterERateLimit(): void
    {
        $this->transport->respondRaw(503, '{"code":503,"status":"SERVICE_UNAVAILABLE","message":"x"}', [
            'Retry-After' => '5', 'X-RateLimit-Limit' => '20', 'X-RateLimit-Remaining' => '0',
        ]);
        try {
            $this->client->telephony->originateCall(new OriginateCallRequest('1000', '5511'));
            self::fail('esperava ServiceUnavailableException');
        } catch (ServiceUnavailableException $e) {
            self::assertSame(5, $e->retryAfter);
            self::assertSame(20, $e->rateLimit?->limit);
        }
    }

    public function testSucessoVazioOuRedirecionamentoSaoErro(): void
    {
        $this->transport->respondRaw(200, '');
        try {
            $this->client->telephony->originateCall(new OriginateCallRequest('1000', '5511'));
            self::fail('2xx vazio deveria falhar');
        } catch (UnexpectedResponseException $e) {
            self::assertSame(200, $e->getCode());
        }

        $this->transport->respondRaw(301, '', ['Location' => 'https://x/api']);
        $this->expectException(UnexpectedResponseException::class);
        $this->client->telephony->originateCall(new OriginateCallRequest('1000', '5511'));
    }

    public function testOnResponseRecebeRateLimit(): void
    {
        $transport = new FakeTransport();
        $infos = [];
        $client = new Client('t.wonit.cloud', 'sk_x', new Options(
            transport: $transport,
            onResponse: static function (ResponseInfo $i) use (&$infos): void {
                $infos[] = $i;
            },
        ));
        $transport->respond(['total' => 0, 'items' => []], 200, ['X-RateLimit-Limit' => '120', 'X-RateLimit-Remaining' => '119']);
        $client->omni->listAgents();

        self::assertCount(1, $infos);
        self::assertSame(119, $infos[0]->rateLimit?->remaining);
        self::assertSame(10.0, $transport->last()->connectTimeout);
    }

    public function testAssinaturaDoWebhook(): void
    {
        $corpo = '{"events":[{"id":"e1","type":"call.ended","created_at":"2026-10-27T15:00:00Z","call":{"call_id":"AC-1","status":"completed","start_time":"2026-10-27T14:56:00Z","is_abandoned":false}}]}';
        $t = 1761594000;
        $header = "t=$t,v1=" . hash_hmac('sha256', "$t.$corpo", 'novo') . ',v1=' . hash_hmac('sha256', "$t.$corpo", 'antigo');
        $w = $this->client->webhooks;

        self::assertTrue($w->isValid($header, $corpo, 'antigo', now: $t));
        self::assertTrue($w->isValid($header, $corpo, ['outro', 'novo'], now: $t));
        self::assertFalse($w->isValid($header, $corpo, 'errado', now: $t));
        self::assertFalse($w->isValid($header, $corpo, 'novo', now: $t + 301));
        self::assertFalse($w->isValid($header, $corpo . ' ', 'novo', now: $t));
        self::assertFalse($w->isValid('v1=abc', $corpo, 'novo', now: $t));

        $lote = $w->decode($corpo);
        self::assertSame(WebhookEvent::CALL_ENDED, $lote->events[0]->type);
        self::assertSame('AC-1', $lote->events[0]->call?->callId);

        $this->expectException(WebhookSignatureException::class);
        $w->verify($header, $corpo, 'errado', now: $t);
    }
}
