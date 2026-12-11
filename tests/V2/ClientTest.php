<?php

declare(strict_types=1);

namespace WonitTecnologia\Interage\Tests\V2;

use PHPUnit\Framework\TestCase;
use WonitTecnologia\Interage\Tests\V2\Support\FakeTransport;
use WonitTecnologia\Interage\V2\Client;
use WonitTecnologia\Interage\V2\ErrorCode;
use WonitTecnologia\Interage\V2\Exception\ApiException;
use WonitTecnologia\Interage\V2\Exception\InvalidArgumentException;
use WonitTecnologia\Interage\V2\Model\CampaignContactInput;
use WonitTecnologia\Interage\V2\Model\CampaignCreateRequest;
use WonitTecnologia\Interage\V2\Model\CampaignCreateRequestTemplate;
use WonitTecnologia\Interage\V2\Model\ContactUpdate;
use WonitTecnologia\Interage\V2\Model\ExtensionForwardingRequest;
use WonitTecnologia\Interage\V2\Model\MessageSendRequest;
use WonitTecnologia\Interage\V2\Options;

final class ClientTest extends TestCase
{
    private FakeTransport $t;
    private Client $cli;

    private const RAMAL = [
        'number' => '1010', 'name' => 'Recepção', 'caller_id' => null, 'status' => 'online',
        'registered' => true, 'in_call' => false, 'dnd' => false,
        'forwarding' => ['always' => null, 'no_answer' => '1020', 'busy' => null], 'user' => null,
    ];

    protected function setUp(): void
    {
        $this->t = new FakeTransport();
        $this->cli = new Client('tenant.wonit.cloud', 'sk_teste', new Options(transport: $this->t));
    }

    public function testConfiguracao(): void
    {
        $this->expectException(InvalidArgumentException::class);
        new Client('tenant.wonit.cloud', ' ');
    }

    public function testAutenticacaoECaminho(): void
    {
        $this->t->data(self::RAMAL);
        $r = $this->cli->extensions->get('10/10');
        $req = $this->t->last();
        self::assertSame('GET', $req->method);
        self::assertSame('https://tenant.wonit.cloud/api/public/v2/extensions/10%2F10', $req->url);
        self::assertSame('Bearer sk_teste', $req->headers['Authorization']);
        self::assertSame('interage-sdk-php/' . Client::VERSION, $req->headers['User-Agent']);
        self::assertSame('1020', $r->forwarding->noAnswer);
        self::assertNull($r->callerId);
        self::assertNull($r->user);
    }

    public function testPaginacaoSegueOCursor(): void
    {
        $this->t
            ->data([self::RAMAL], 200, ['next_cursor' => 'c2', 'page_size' => 1, 'total' => 2])
            ->data([['number' => '1011'] + self::RAMAL], 200, ['next_cursor' => null, 'page_size' => 1, 'total' => 2]);
        $numeros = [];
        foreach ($this->cli->extensions->all(status: 'online', pageSize: 1) as $r) {
            $numeros[] = $r->number;
        }
        self::assertSame(['1010', '1011'], $numeros);
        self::assertSame(['status' => 'online', 'page_size' => '1', 'cursor' => 'c2'], $this->t->lastQuery());
    }

    public function testPaginaUnica(): void
    {
        $this->t->data([], 200, ['next_cursor' => null, 'page_size' => 50, 'total' => 0]);
        $p = $this->cli->calls->listActive();
        self::assertSame([], $p->items);
        self::assertFalse($p->hasNext());
        self::assertStringEndsWith('/calls/active', $this->t->last()->url);
    }

    public function testQueryComDataEBool(): void
    {
        $this->t->data([], 200, ['page_size' => 50, 'total' => 0]);
        $de = new \DateTimeImmutable('2026-11-01T00:00:00-03:00');
        $this->cli->calls->list(from: $de, to: $de->modify('+1 day'), direction: 'inbound');
        self::assertSame(['from' => '2026-11-01T00:00:00-03:00', 'to' => '2026-11-02T00:00:00-03:00', 'direction' => 'inbound'], $this->t->lastQuery());

        $this->t->data([], 200, ['page_size' => 50, 'total' => 0]);
        $this->cli->instances->list(active: false);
        self::assertSame(['active' => 'false'], $this->t->lastQuery());
    }

    public function testAlteracaoParcial(): void
    {
        $this->t->data(['id' => 'c1', 'name' => 'Ana', 'created_at' => '2026-11-13T14:05:00-03:00', 'updated_at' => '2026-11-13T14:05:00-03:00']);
        $c = $this->cli->contacts->update('c1', new ContactUpdate(email: 'ana@x.com', company: null, customInfo: []));
        self::assertSame('PATCH', $this->t->last()->method);
        self::assertSame('{"email":"ana@x.com","company":null,"custom_info":{}}', $this->t->last()->body);
        self::assertSame('-03:00', $c->createdAt->format('P'));

        $this->t->data(self::RAMAL);
        $this->cli->extensions->setForwarding('1010', new ExtensionForwardingRequest(always: null));
        self::assertSame('{"always":null}', $this->t->last()->body);
    }

    public function testCorpoVazioViraObjeto(): void
    {
        $this->t->data(['protocol' => 'P1', 'status' => 'finished', 'created_at' => '2026-11-15T10:00:00-03:00']);
        $c = $this->cli->conversations->close('P1');
        self::assertSame('P1', $c->protocol);
        self::assertSame('{}', $this->t->last()->body);
        self::assertSame('application/json', $this->t->last()->headers['Content-Type']);
    }

    public function testErroDaAPI(): void
    {
        $this->t->raw(409, json_encode([
            'title' => 'Conversa já ativa', 'status' => 409, 'code' => 'CONVERSATION_ALREADY_ACTIVE',
            'detail' => 'Já existe conversa.', 'protocol' => 'P9',
            'errors' => [['field' => 'to', 'message' => 'x']],
        ]), ['Content-Type' => 'application/problem+json']);
        try {
            $this->cli->conversations->sendMessage('P1', new MessageSendRequest(type: 'text', content: 'oi'));
            self::fail('sem exceção');
        } catch (ApiException $e) {
            self::assertSame(409, $e->status);
            self::assertTrue($e->is(ErrorCode::CONVERSATION_ALREADY_ACTIVE));
            self::assertSame('P9', $e->extra('protocol'));
            self::assertSame('to', $e->errors[0]->field);
            self::assertArrayNotHasKey('code', $e->extras);
        }
    }

    public function testProvedorSemResposta(): void
    {
        $this->t->raw(503, json_encode(['title' => 'Provedor sem resposta', 'status' => 503, 'code' => 'PROVIDER_UNAVAILABLE', 'message_id' => 7, 'retry_after_seconds' => 10]), ['Retry-After' => '10']);
        try {
            $this->cli->conversations->sendMessage('P1', new MessageSendRequest(type: 'text', content: 'oi'));
            self::fail('sem exceção');
        } catch (ApiException $e) {
            self::assertTrue($e->isProviderUnavailable());
            self::assertSame(10, $e->retryAfter);
            self::assertSame(7, $e->extra('message_id'));
        }
    }

    public function testErroForaDoFormato(): void
    {
        $this->t->raw(502, '<html>Bad Gateway</html>', ['X-RateLimit-Limit' => '100', 'X-RateLimit-Remaining' => '3', 'X-RateLimit-Scope' => 'tenant']);
        try {
            $this->cli->identify();
            self::fail('sem exceção');
        } catch (ApiException $e) {
            self::assertSame('', $e->errorCode);
            self::assertSame('<html>Bad Gateway</html>', $e->detail);
            self::assertSame(3, $e->rateLimit?->remaining);
        }
    }

    public function testCampanhaComContatos(): void
    {
        $this->t->data(['id' => 'k1', 'name' => 'BF', 'status' => 'pending', 'created_at' => '2026-11-15T10:00:00-03:00', 'updated_at' => '2026-11-15T10:00:00-03:00',
            'import' => ['source' => 'contacts', 'status' => 'done', 'total_rows' => 2, 'processed_rows' => 1, 'failed_rows' => 1, 'error' => null,
                'rejected' => [['index' => 1, 'phone' => '123', 'reason' => 'telefone inválido']]]], 201);
        $in = new CampaignCreateRequest(
            template: new CampaignCreateRequestTemplate(id: 'tpl'),
            name: 'BF',
            instanceId: 'wh',
            contacts: [
                new CampaignContactInput(phone: '5547999990001', name: 'Maria', variables: ['Maria', '20/12']),
                new CampaignContactInput(phone: '123', variables: ['João', '21/12']),
            ],
        );
        $c = $this->cli->campaigns->create($in, 'chave-1');
        $req = $this->t->last();
        $corpo = json_decode((string) $req->body, true, flags: JSON_THROW_ON_ERROR);
        self::assertSame('k1', $c->id);
        self::assertSame('contacts', $c->import?->source);
        self::assertSame('telefone inválido', $c->import?->rejected[0]->reason);
        self::assertSame('chave-1', $req->headers['Idempotency-Key']);
        self::assertSame(['Maria', '20/12'], $corpo['contacts'][0]['variables']);
        self::assertSame('123', $corpo['contacts'][1]['phone']);
        self::assertNull($corpo['group_ids']);
        self::assertArrayNotHasKey('collision_policy', $corpo);
        self::assertStringEndsWith('/api/public/v2/campaigns', $req->url);
    }

    public function testRespostasDePesquisa(): void
    {
        $this->t->data([['id' => 'r1', 'status' => 'answered', 'score' => 4, 'nps_category' => 'detractor', 'has_comment' => true,
            'survey' => ['id' => 's1', 'name' => 'NPS', 'kind' => 'nps', 'type' => 'chat', 'scale' => ['from' => 0, 'to' => 10]],
            'contact' => ['id' => null, 'name' => 'Maria', 'phone' => '5547999998888'], 'sent_at' => '2026-11-28T14:02:11-03:00',
            'answered_at' => '2026-11-28T14:05:40-03:00']], 200, ['page_size' => 50, 'total' => 1, 'next_cursor' => null]);
        $de = new \DateTimeImmutable('2026-11-01T00:00:00-03:00');
        $p = $this->cli->surveys->listResponses(from: $de, to: $de->modify('+1 month'), status: 'answered', minScore: 0, maxScore: 6);
        self::assertSame(['from' => '2026-11-01T00:00:00-03:00', 'to' => '2026-12-01T00:00:00-03:00', 'status' => 'answered',
            'min_score' => '0', 'max_score' => '6'], $this->t->lastQuery());
        self::assertStringEndsWith('/api/public/v2/surveys/responses', explode('?', $this->t->last()->url)[0]);
        self::assertSame(4, $p->items[0]->score);
        self::assertSame('detractor', $p->items[0]->npsCategory);
        self::assertSame(10, $p->items[0]->survey->scale->to);

        $this->t->data(['id' => 's1', 'name' => 'NPS', 'kind' => 'nps', 'type' => 'chat', 'active' => true, 'scale' => ['from' => 0, 'to' => 10],
            'message' => null, 'follow_up_question' => null, 'created_at' => '2026-08-01T10:00:00-03:00', 'updated_at' => '2026-08-01T10:00:00-03:00',
            'stats' => ['from' => '2026-11-01T00:00:00-03:00', 'to' => '2026-12-01T00:00:00-03:00', 'sent' => 10, 'answered' => 5, 'waiting' => 0,
                'expired' => 5, 'invalid' => 0, 'response_rate' => 50.0, 'average_score' => 8.4, 'distribution' => [['score' => 10, 'count' => 3]],
                'nps' => ['score' => 20, 'promoters' => 3, 'passives' => 1, 'detractors' => 1], 'csat' => null]]);
        $s = $this->cli->surveys->get('s1');
        self::assertSame([], $this->t->lastQuery());
        self::assertSame(20, $s->stats->nps?->score);
        self::assertNull($s->stats->csat);
    }

    public function testExcluirSemCorpo(): void
    {
        $this->t->raw(204, '');
        $this->cli->extensions->delete('1010', force: true);
        self::assertSame('DELETE', $this->t->last()->method);
        self::assertNull($this->t->last()->body);
        self::assertSame(['force' => 'true'], $this->t->lastQuery());
    }
}
