<?php

declare(strict_types=1);

namespace WonitTecnologia\Interage\V2\Internal;

/**
 * As operações da API v2 que o SDK usa. O teste confere que casam com o openapi.json da v2:
 * nenhuma rota da API sem método no SDK, nenhuma rota no SDK que a API não tem.
 *
 * @internal Não faz parte da API pública do SDK.
 */
final class Routes
{
    /** @var array<string, Route>|null */
    private static ?array $todas = null;

    /** @return array<string, Route> nome => rota */
    public static function all(): array
    {
        return self::$todas ??= [
            'identify' => new Route('GET', ''),

            'extensions.list' => new Route('GET', '/extensions'),
            'extensions.create' => new Route('POST', '/extensions'),
            'extensions.get' => new Route('GET', '/extensions/{number}'),
            'extensions.update' => new Route('PATCH', '/extensions/{number}'),
            'extensions.delete' => new Route('DELETE', '/extensions/{number}'),
            'extensions.dnd' => new Route('PUT', '/extensions/{number}/dnd'),
            'extensions.forwarding' => new Route('PUT', '/extensions/{number}/forwarding'),
            'extensions.password' => new Route('POST', '/extensions/{number}/password'),

            'calls.list' => new Route('GET', '/calls'),
            'calls.originate' => new Route('POST', '/calls'),
            'calls.active' => new Route('GET', '/calls/active'),
            'calls.get' => new Route('GET', '/calls/{call_id}'),
            'calls.recordingLink' => new Route('POST', '/calls/{call_id}/recording-link'),

            'contacts.list' => new Route('GET', '/contacts'),
            'contacts.create' => new Route('POST', '/contacts'),
            'contacts.batch' => new Route('POST', '/contacts/batch'),
            'contacts.get' => new Route('GET', '/contacts/{id}'),
            'contacts.update' => new Route('PATCH', '/contacts/{id}'),
            'contacts.delete' => new Route('DELETE', '/contacts/{id}'),

            'instances.list' => new Route('GET', '/instances'),
            'templates.list' => new Route('GET', '/templates'),
            'queues.list' => new Route('GET', '/queues'),
            'users.list' => new Route('GET', '/users'),
            'users.get' => new Route('GET', '/users/{id}'),

            'conversations.list' => new Route('GET', '/conversations'),
            'conversations.start' => new Route('POST', '/conversations'),
            'conversations.active' => new Route('GET', '/conversations/active'),
            'conversations.get' => new Route('GET', '/conversations/{protocol}'),
            'conversations.close' => new Route('POST', '/conversations/{protocol}/close'),
            'conversations.transfer' => new Route('POST', '/conversations/{protocol}/transfer'),
            'conversations.messages' => new Route('GET', '/conversations/{protocol}/messages'),
            'conversations.sendMessage' => new Route('POST', '/conversations/{protocol}/messages'),
            'conversations.message' => new Route('GET', '/conversations/{protocol}/messages/{id}'),
            'conversations.fileLink' => new Route('POST', '/conversations/{protocol}/messages/{id}/file-link'),

            'messages.sendTemplate' => new Route('POST', '/messages'),

            'campaigns.list' => new Route('GET', '/campaigns'),
            'campaigns.create' => new Route('POST', '/campaigns'),
            'campaigns.get' => new Route('GET', '/campaigns/{id}'),
            'campaigns.delete' => new Route('DELETE', '/campaigns/{id}'),
            'campaigns.start' => new Route('POST', '/campaigns/{id}/start'),
            'campaigns.pause' => new Route('POST', '/campaigns/{id}/pause'),
            'campaigns.cancel' => new Route('POST', '/campaigns/{id}/cancel'),
            'campaigns.contacts' => new Route('GET', '/campaigns/{id}/contacts'),

            'surveys.list' => new Route('GET', '/surveys'),
            'surveys.get' => new Route('GET', '/surveys/{id}'),
            'surveys.responses' => new Route('GET', '/surveys/responses'),
            'surveys.response' => new Route('GET', '/surveys/responses/{id}'),
        ];
    }

    public static function get(string $nome): Route
    {
        return self::all()[$nome] ?? throw new \LogicException('rota desconhecida: ' . $nome);
    }
}
