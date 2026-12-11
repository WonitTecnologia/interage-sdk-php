<?php

declare(strict_types=1);

namespace WonitTecnologia\Interage\V2;

use WonitTecnologia\Interage\Http\CurlTransport;
use WonitTecnologia\Interage\V2\Exception\InvalidArgumentException;
use WonitTecnologia\Interage\V2\Internal\HttpClient;
use WonitTecnologia\Interage\V2\Internal\Routes;
use WonitTecnologia\Interage\V2\Model\Identification;
use WonitTecnologia\Interage\V2\Resource\Calls;
use WonitTecnologia\Interage\V2\Resource\Campaigns;
use WonitTecnologia\Interage\V2\Resource\Contacts;
use WonitTecnologia\Interage\V2\Resource\Conversations;
use WonitTecnologia\Interage\V2\Resource\Extensions;
use WonitTecnologia\Interage\V2\Resource\Instances;
use WonitTecnologia\Interage\V2\Resource\Messages;
use WonitTecnologia\Interage\V2\Resource\Queues;
use WonitTecnologia\Interage\V2\Resource\Templates;
use WonitTecnologia\Interage\V2\Resource\Surveys;
use WonitTecnologia\Interage\V2\Resource\Users;

/**
 * Cliente da API pública v2 (/api/public/v2). Cada propriedade cobre um recurso.
 *
 *     $cli = new Client('SEU-TENANT.wonit.cloud', 'sk_xxxxxxxx');
 *     $ramal = $cli->extensions->get('1001');
 *     foreach ($cli->conversations->all(from: $inicio, to: $fim) as $conversa) { ... }
 *
 * O token precisa ser da v2 (Admin › Configurações › Geral › API Tokens); token da v1 recebe
 * 403 TOKEN_VERSION_MISMATCH. Os erros da API são ApiException (RFC 9457), com errorCode estável.
 */
final class Client
{
    /** Versão do SDK da v2, enviada no User-Agent (interage-sdk-php/<VERSION>). */
    public const VERSION = '2.2.0';

    /** Ramais: lista, detalhe, criar, alterar, excluir, não perturbe, desvios e senha SIP. */
    public readonly Extensions $extensions;
    /** Ligações: click to call, histórico, em curso, detalhe e link da gravação. */
    public readonly Calls $calls;
    /** Contatos: lista, detalhe, criar, alterar, excluir e lote. */
    public readonly Contacts $contacts;
    /** Canais (instâncias) do omnichannel. */
    public readonly Instances $instances;
    /** Templates de mensagem (HSM) do WhatsApp. */
    public readonly Templates $templates;
    /** Filas de chat e de voz. */
    public readonly Queues $queues;
    /** Usuários, com o estado no chat e na voz. */
    public readonly Users $users;
    /** Conversas: em andamento, histórico, detalhe, mensagens, iniciar, enviar, encerrar e transferir. */
    public readonly Conversations $conversations;
    /** Template avulso (POST /messages), fora de conversa. */
    public readonly Messages $messages;
    /** Campanhas de disparo. */
    public readonly Campaigns $campaigns;
    /** Pesquisas de satisfação: configuração, números (NPS, CSAT, média) e respostas. */
    public readonly Surveys $surveys;

    private readonly HttpClient $http;

    /**
     * @param string $baseUrl Domínio do tenant (ex.: SEU-TENANT.wonit.cloud). Sem esquema, o SDK
     *                        usa https:// (ou http:// com Options::$insecure).
     * @param string $token   Token de API da v2 (sk_...).
     * @throws InvalidArgumentException
     */
    public function __construct(string $baseUrl, string $token, ?Options $options = null)
    {
        $baseUrl = rtrim(trim($baseUrl), '/');
        if ($baseUrl === '') {
            throw new InvalidArgumentException('interage: baseUrl não pode ser vazia');
        }
        if (trim($token) === '') {
            throw new InvalidArgumentException('interage: token não pode ser vazio');
        }
        $options ??= new Options();
        if (!preg_match('#^https?://#i', $baseUrl)) {
            $baseUrl = ($options->insecure ? 'http://' : 'https://') . $baseUrl;
        }
        $this->http = new HttpClient(
            $baseUrl . '/api/public/v2',
            $token,
            $options->transport ?? new CurlTransport(),
            $options->timeout,
            'interage-sdk-php/' . self::VERSION,
        );
        $this->extensions = new Extensions($this->http);
        $this->calls = new Calls($this->http);
        $this->contacts = new Contacts($this->http);
        $this->instances = new Instances($this->http);
        $this->templates = new Templates($this->http);
        $this->queues = new Queues($this->http);
        $this->users = new Users($this->http);
        $this->conversations = new Conversations($this->http);
        $this->messages = new Messages($this->http);
        $this->campaigns = new Campaigns($this->http);
        $this->surveys = new Surveys($this->http);
    }

    /**
     * Quem é o token: tenant, nome, validade, permissões e limite. É sempre liberada, mesmo sem
     * nenhuma operação marcada no token: serve para testar a conexão.
     */
    public function identify(): Identification
    {
        $r = Routes::get('identify');
        $data = $this->http->json($r->method, $r->path());
        return Identification::fromArray(is_array($data) ? $data : []);
    }
}
