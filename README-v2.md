# interage-sdk-php — API v2

SDK PHP oficial da **API pública v2** da plataforma **Interage+** (Wonit), em `/api/public/v2`,
no namespace `WonitTecnologia\Interage\V2`.

- PHP **8.1+**, sem dependências — usa só as extensões `curl` e `json`.
- Respostas tipadas: objetos com propriedades `readonly`, datas como `DateTimeImmutable` (com o
  fuso do cliente) e campos que a API devolve como `null` expostos como `null`.
- Listas com gerador que segue a paginação sozinho e erros com código estável.
- Mesmo contrato do [SDK Go v2](https://github.com/WonitTecnologia/interage-sdk-go/tree/main/v2):
  os modelos são gerados dos tipos dele.

> A **v1** da API (`/api/public`) continua no namespace `WonitTecnologia\Interage` deste mesmo
> pacote e **deixa de funcionar em 15/03/2027**. Veja [Migrar da v1](#migrar-da-v1).

---

## Instalação

```bash
composer require wonittecnologia/interage-sdk-php
```

## Token

Crie um token em **Admin › Configurações › Geral › API Tokens** e libere as operações que a
integração usa. Todo token novo é da v2. Um token da v1 recebe `403 TOKEN_VERSION_MISMATCH`.

## Início rápido

```php
<?php

require 'vendor/autoload.php';

use WonitTecnologia\Interage\V2\Client;

// Domínio do seu tenant (https:// é adicionado automaticamente).
$cli = new Client('SEU-TENANT.wonit.cloud', 'sk_xxxxxxxxxxxx');

// Confere o token: tenant, validade, permissões e limite.
$id = $cli->identify();
echo 'conectado em ', $id->tenant->domain, PHP_EOL;

// Ligações dos últimos 7 dias, todas as páginas.
$fim = new DateTimeImmutable();
foreach ($cli->calls->all(from: $fim->modify('-7 days'), to: $fim) as $ligacao) {
    echo $ligacao->id, ' ', $ligacao->startedAt->format('d/m H:i'), PHP_EOL;
}
```

## Recursos

| Propriedade | Rotas | Métodos |
|---|---|---|
| `identify()` | `GET /` | identificação do token |
| `$cli->extensions` | `/extensions` | `list`, `all`, `get`, `create`, `update`, `delete`, `setDnd`, `setForwarding`, `resetPassword` |
| `$cli->calls` | `/calls` | `list`, `all`, `get`, `listActive`, `allActive`, `originate` (click to call), `recordingLink` |
| `$cli->contacts` | `/contacts` | `list`, `all`, `get`, `create`, `update`, `delete`, `batch` |
| `$cli->instances` | `/instances` | `list`, `all` |
| `$cli->templates` | `/templates` | `list`, `all` |
| `$cli->queues` | `/queues` | `list`, `all` |
| `$cli->users` | `/users` | `list`, `all`, `get` |
| `$cli->conversations` | `/conversations` | `list`, `all` (histórico), `listActive`, `allActive`, `get`, `start`, `close`, `transfer`, `listMessages`, `allMessages`, `getMessage`, `sendMessage`, `fileLink` |
| `$cli->messages` | `/messages` | `sendTemplate` (template avulso, fora de conversa) |
| `$cli->campaigns` | `/campaigns` | `list`, `all`, `get`, `create`, `start`, `pause`, `cancel`, `delete`, `listContacts`, `allContacts` |
| `$cli->surveys` | `/surveys` | `list`, `all`, `get`, `listResponses`, `allResponses`, `getResponse` |

Os filtros são argumentos nomeados (`$cli->users->list(chatStatus: 'online')`). Os corpos são os
modelos de `WonitTecnologia\Interage\V2\Model` (`ContactCreate`, `MessageTemplateRequest`...). A
referência de cada campo está no `openapi.json` da v2
(`https://SEU-TENANT.wonit.cloud/api/public/v2/docs/openapi.json`) e em
[docs.wonit.cloud](https://docs.wonit.cloud/api-docs).

## Paginação

`list` devolve uma `Page` (`items`, `nextCursor`, `total`, `hasNext()`). `total` só vem na
primeira página (`null` nas seguintes) e `nextCursor` só quando há mais itens. `all` é um gerador
que percorre todas as páginas, pedindo a próxima só quando a anterior acaba:

```php
foreach ($cli->contacts->all(phone: '5511999998888') as $contato) {
    echo $contato->name, PHP_EOL;
}

// À mão:
$pagina = $cli->contacts->list(pageSize: 100);
while ($pagina->hasNext()) {
    $pagina = $cli->contacts->list(pageSize: 100, cursor: $pagina->nextCursor);
}
```

Ao paginar à mão, repita os mesmos filtros e a mesma ordenação: o cursor só vale na consulta que
o gerou (com outro filtro, a API responde 400 no campo `cursor`).

### Ordenação

As listas de cadastro (ramais, contatos, usuários, filas, instâncias, templates e campanhas)
aceitam `sort` (o campo, descrito em cada `list`) e `order` (`asc` ou `desc`):

```php
$pagina = $cli->contacts->list(sort: 'created_at', order: 'desc');
```

## Erros

Todo erro da API é uma `V2\Exception\ApiException` (RFC 9457): `status`, `errorCode` (estável, em
inglês), `title` e `detail` (pt-BR), `errors` com **todos** os campos recusados de uma vez,
`extras` com os membros a mais do código, `retryAfter` e `rateLimit`. Todas as exceções do SDK
implementam `WonitTecnologia\Interage\Exception\InterageException`; falha de rede é
`TransportException`.

```php
use WonitTecnologia\Interage\V2\ErrorCode;
use WonitTecnologia\Interage\V2\Exception\ApiException;

try {
    $cli->conversations->start($pedido);
} catch (ApiException $e) {
    match (true) {
        $e->is(ErrorCode::CONVERSATION_ALREADY_ACTIVE) => $protocolo = $e->extra('protocol'),
        $e->is(ErrorCode::VALIDATION_ERROR) => array_map(fn ($f) => print("{$f->field}: {$f->message}\n"), $e->errors),
        $e->is(ErrorCode::RATE_LIMIT_EXCEEDED) => sleep($e->retryAfter ?? 1),
        default => throw $e,
    };
}
```

Decida pelo `errorCode`, não pelo texto de `detail`. A lista completa está em `ErrorCode`.

O SDK não repete requisições sozinho. Nos envios (`messages->sendTemplate`,
`conversations->start`, `conversations->sendMessage`), `PROVIDER_REJECTED` (502) é recusa do
provedor e não adianta repetir; `PROVIDER_UNAVAILABLE` (503, `$e->isProviderUnavailable()`) é
falha de comunicação: o envio **não foi confirmado e pode ter chegado**. Consulte a mensagem pelo
extra `message_id`, quando vier, antes de enviar de novo.

## Alteração parcial

No `update` de contato e de ramal e no `setForwarding`, a API distingue **campo ausente** (fica
como está), **null** (limpa ou desliga) e **valor**. Nesses modelos, basta não passar o campo:

```php
use WonitTecnologia\Interage\V2\Model\ContactUpdate;
use WonitTecnologia\Interage\V2\Model\ExtensionForwardingRequest;

$cli->contacts->update($id, new ContactUpdate(
    email: 'joao@empresa.com', // troca
    company: null,             // limpa
    labels: [],                // tira todas as etiquetas
    // name não informado: não muda
));

$cli->extensions->setForwarding('1001', new ExtensionForwardingRequest(
    always: '11999990000', // liga o desvio sempre
    noAnswer: null,        // desliga o desvio de não atendida
));
```

## Mensagens

```php
use WonitTecnologia\Interage\V2\Model\MessageSendRequest;
use WonitTecnologia\Interage\V2\Model\MessageTemplateRequest;
use WonitTecnologia\Interage\V2\Model\MessageTemplateRequestTemplate;

// Template fora de conversa. A resposta do contato em até 24 h reabre a conversa.
$envio = $cli->messages->sendTemplate(new MessageTemplateRequest(
    template: new MessageTemplateRequestTemplate(id: $template, params: ['Ana']),
    instanceId: $instancia,
    to: '5511999998888',
));

// Mensagem livre numa conversa em andamento (dentro da janela de 24 h do WhatsApp).
$msg = $cli->conversations->sendMessage($envio->protocol, new MessageSendRequest(type: 'text', content: 'Olá!'));
$status = $cli->conversations->getMessage($envio->protocol, $msg->id)->status;
```

## Campanhas

```php
use WonitTecnologia\Interage\V2\Model\CampaignContactInput;
use WonitTecnologia\Interage\V2\Model\CampaignCreateRequest;
use WonitTecnologia\Interage\V2\Model\CampaignCreateRequestTemplate;

// Os contatos na própria chamada (até 10.000), cada um com os valores do template.
$cp = $cli->campaigns->create(new CampaignCreateRequest(
    template: new CampaignCreateRequestTemplate(id: $template),
    name: 'Lembrete de consulta',
    instanceId: $instancia,
    contacts: [
        new CampaignContactInput(phone: '5547999990001', name: 'Maria', variables: ['Maria', '20/12 às 08:30']),
        new CampaignContactInput(phone: '5547999990002', name: 'João', variables: ['João', '20/12 às 09:00']),
    ],
), idempotencyKey: $chave);

// Ou grupos de contatos já cadastrados, com a mesma mensagem para todos.
$cp = $cli->campaigns->create(new CampaignCreateRequest(
    template: new CampaignCreateRequestTemplate(id: $template, params: ['25/12']),
    name: 'Aviso de feriado',
    instanceId: $instancia,
    groupIds: [3, 5],
), idempotencyKey: $chave);
```

Contato sem telefone ou com variável faltando recusa a criação inteira (`ApiException`, com o
contato em `errors[].field`, ex.: `contacts[4].phone`). Telefone inválido ou repetido só fica de
fora: depois da importação, aparece em `import->rejected` do `get`.

Com a mesma `idempotencyKey`, repetir a criação (ex.: depois de um timeout) devolve a campanha já
criada, em vez de disparar duas vezes. Guarde a chave (ex.: um uuid) e repita-a ao tentar de novo.

## Pesquisas

```php
// Números da pesquisa no período (sem período: últimos 30 dias).
$p = $cli->surveys->get($pesquisaId, from: $inicio, to: $fim);
echo "NPS: {$p->stats->nps?->score} de {$p->stats->answered} respostas\n";

// Detratores do período (até 3 meses), com o comentário de cada um.
foreach ($cli->surveys->allResponses(from: $inicio, to: $fim, surveyId: $pesquisaId, minScore: 0, maxScore: 6) as $r) {
    if ($r->hasComment) {
        $d = $cli->surveys->getResponse($r->id);
        // $d->comment->text, ou $d->comment->audioUrl (link de 24 h)
    }
}
```

## Webhooks

Os webhooks (Admin › Integrações › Webhooks) entregam os eventos no formato da v2. O SDK confere a
assinatura `X-Interage-Signature` contra o corpo cru e decodifica o lote:

```php
use WonitTecnologia\Interage\V2\Exception\WebhookSignatureException;
use WonitTecnologia\Interage\V2\Webhook\Webhook;

try {
    $lote = Webhook::parse(getenv('INTERAGE_WEBHOOK_SECRET'), $_SERVER['HTTP_X_INTERAGE_SIGNATURE'] ?? '', file_get_contents('php://input'));
} catch (WebhookSignatureException) {
    http_response_code(401);
    exit;
}
foreach ($lote->events as $ev) { // na ordem do array
    match ($ev->type) {
        Webhook::EVENT_MESSAGE_CREATED => print($ev->conversation->protocol . ': ' . $ev->message->content . "\n"),
        Webhook::EVENT_CALL_ENDED => print($ev->call->id . "\n"),
        Webhook::EVENT_EXTENSION_STATUS_CHANGED => print($ev->extension->extension->number . ' ' . $ev->extension->previousStatus . ' → ' . $ev->extension->extension->status . "\n"),
        default => null,
    };
}
http_response_code(204);
```

`$ev->id` se repete só em reentrega: use-o para não processar o mesmo evento duas vezes. A
tolerância padrão de horário da assinatura é de 5 minutos (`Webhook::DEFAULT_TOLERANCE`). Na troca
do segredo, a API assina com os dois segredos por 24 h, e qualquer um vale.

## Opções

```php
use WonitTecnologia\Interage\V2\Options;

$cli = new Client('SEU-TENANT.wonit.cloud', $token, new Options(
    timeout: 10,             // segundos; padrão 30
    transport: $meuTransporte, // WonitTecnologia\Interage\Http\Transport: proxy, cliente do framework, testes
));
```

Leituras (`GET`) podem ser repetidas com segurança; para criar campanha, use a `idempotencyKey`.

## Migrar da v1

1. Crie um token novo (todo token novo é da v2) com as operações que a integração usa.
2. Troque `WonitTecnologia\Interage\Client` por `WonitTecnologia\Interage\V2\Client`. Os dois
   convivem no mesmo projeto: dá para migrar um recurso por vez, cada um com o seu token.
3. Ajuste as chamadas:

| v1 (`WonitTecnologia\Interage`) | v2 (`WonitTecnologia\Interage\V2`) |
|---|---|
| `telephony->listExtensions` | `extensions->list` / `all` (e `get`, `create`, `update`, `setDnd`, `setForwarding`... novos) |
| `telephony->listCallHistory` | `calls->list` / `all` (cursor, `from`/`to` com fuso) |
| `telephony->listActiveCalls` | `calls->listActive` / `allActive` (paginado) |
| `telephony->originateCall` | `calls->originate($ramal, $destino)` |
| `telephony->createRecordingTempLink` | `calls->recordingLink` |
| `contacts->list` / `get` | `contacts->list` / `get` |
| `contacts->getByPhone` | `contacts->list(phone: ...)` |
| `contacts->batchCreate` | `contacts->batch` |
| `omni->listQueues` | `queues->list` (filas de chat e de voz, `channel`) |
| `omni->listAgents` | `users->list` (por e-mail, com o estado no chat e na voz) |
| `omni->listConversations` | `conversations->listActive` (em andamento) ou `conversations->list` (histórico) |
| `omni->getConversationHistory` | `conversations->listMessages` / `allMessages` |
| `omni->closeConversation` | `conversations->close` |
| `omni->transferConversation` | `conversations->transfer` (fila e usuário pelo id de `/queues` e `/users`) |
| `omni->createMessageFileTempLink` | `conversations->fileLink($protocolo, $id, $validade)` |
| `messages->listInstances` / `listTemplates` | `instances->list` / `templates->list` |
| `messages->sendTemplate` | `messages->sendTemplate` (avulso) ou `conversations->start` (abre conversa) |
| `messages->sendMessage` | `conversations->sendMessage($protocolo, ...)` |
| `messages->getMessageStatus` | `conversations->getMessage($protocolo, $id)` |
| `campaigns->*` | `campaigns->*` (com `contacts` no lugar do CSV, `listContacts`, `idempotencyKey`) |
| exceção por status (`NotFoundException`...) | `ApiException` com `errorCode` (`$e->is(ErrorCode::NOT_FOUND)`) |
| `page`/`pageSize` | cursor (`all` ou `cursor:`) |

O que muda no formato: nomes em inglês por recurso, ids públicos (uuid) em filas, usuários,
contatos e instâncias, horários com fuso, `null` em vez de string vazia e erros RFC 9457.

## Desenvolvimento

Os modelos (`src/V2/Model`) são gerados do `types_gen.go` do SDK Go v2 — que é gerado do código
da API —, com Go 1.24:

```bash
(cd tools/gerar-modelos-v2 && go run . -go ../../../interage-sdk-go/v2 -saida ../..)
cp ../wonit-pabx-app-api/docs/publicapi/v2/publicv2_swagger.json tests/V2/fixtures/openapi.json
composer test
```

Os testes falham quando o SDK e o `openapi.json` se afastam: rota sem método, campo a mais ou a
menos em um modelo, código de erro novo, ou tipo que não monta pelo exemplo da spec.

## Licença

MIT — veja [LICENSE](LICENSE).
