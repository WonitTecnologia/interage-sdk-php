<?php

declare(strict_types=1);

namespace WonitTecnologia\Interage\V2;

/**
 * Códigos de erro da API v2 (campo code do Problem, ApiException::$errorCode). São estáveis:
 * decida pelo código, não pelo texto de detail. Código que o SDK ainda não conhece chega como
 * string do mesmo jeito.
 */
final class ErrorCode
{
    public const TOKEN_MISSING = 'TOKEN_MISSING';
    public const TOKEN_CONFLICT = 'TOKEN_CONFLICT';
    public const TOKEN_IN_QUERY_NOT_ALLOWED = 'TOKEN_IN_QUERY_NOT_ALLOWED';
    public const TOKEN_INVALID = 'TOKEN_INVALID';
    public const TOKEN_EXPIRED = 'TOKEN_EXPIRED';
    public const TOKEN_REVOKED = 'TOKEN_REVOKED';
    public const TOKEN_VERSION_MISMATCH = 'TOKEN_VERSION_MISMATCH';
    public const ROUTE_NOT_ALLOWED = 'ROUTE_NOT_ALLOWED';
    public const ACTION_NOT_ALLOWED = 'ACTION_NOT_ALLOWED';
    public const TENANT_INACTIVE = 'TENANT_INACTIVE';
    public const MODULE_NOT_LICENSED = 'MODULE_NOT_LICENSED';
    public const VALIDATION_ERROR = 'VALIDATION_ERROR';
    public const NOT_FOUND = 'NOT_FOUND';
    public const METHOD_NOT_ALLOWED = 'METHOD_NOT_ALLOWED';
    public const RATE_LIMIT_EXCEEDED = 'RATE_LIMIT_EXCEEDED';
    public const IP_RATE_LIMIT_EXCEEDED = 'IP_RATE_LIMIT_EXCEEDED';
    public const TOO_MANY_INVALID_TOKENS = 'TOO_MANY_INVALID_TOKENS';
    public const RECORDING_NOT_FOUND = 'RECORDING_NOT_FOUND';
    public const RECORDING_ARCHIVED = 'RECORDING_ARCHIVED';
    public const FILE_NOT_FOUND = 'FILE_NOT_FOUND';
    public const FILE_ARCHIVED = 'FILE_ARCHIVED';
    public const CONVERSATION_FINISHED = 'CONVERSATION_FINISHED';
    public const CONVERSATION_IN_COEX = 'CONVERSATION_IN_COEX';
    public const SEND_IN_PROGRESS = 'SEND_IN_PROGRESS';
    public const PROVIDER_REJECTED = 'PROVIDER_REJECTED';
    /** Falha de comunicação com o provedor do canal (503). O envio não foi confirmado e pode ter chegado ao contato: consulte a mensagem (extra message_id), quando houver, antes de repetir. */
    public const PROVIDER_UNAVAILABLE = 'PROVIDER_UNAVAILABLE';
    public const CONVERSATION_ALREADY_ACTIVE = 'CONVERSATION_ALREADY_ACTIVE';
    public const SESSION_WINDOW_EXPIRED = 'SESSION_WINDOW_EXPIRED';
    public const CHANNEL_NOT_SUPPORTED = 'CHANNEL_NOT_SUPPORTED';
    public const INSTANCE_INACTIVE = 'INSTANCE_INACTIVE';
    public const IDEMPOTENCY_IN_PROGRESS = 'IDEMPOTENCY_IN_PROGRESS';
    public const IDEMPOTENCY_KEY_REUSED = 'IDEMPOTENCY_KEY_REUSED';
    public const INVALID_CAMPAIGN_STATUS = 'INVALID_CAMPAIGN_STATUS';
    public const CAMPAIGN_STATUS_CHANGED = 'CAMPAIGN_STATUS_CHANGED';
    public const PAYLOAD_TOO_LARGE = 'PAYLOAD_TOO_LARGE';
    public const LICENSE_LIMIT_REACHED = 'LICENSE_LIMIT_REACHED';
    public const EXTENSION_ALREADY_EXISTS = 'EXTENSION_ALREADY_EXISTS';
    public const EXTENSION_IN_USE = 'EXTENSION_IN_USE';
    public const CONTACT_ALREADY_EXISTS = 'CONTACT_ALREADY_EXISTS';
    public const EXTENSION_BUSY = 'EXTENSION_BUSY';
    public const EXTENSION_OFFLINE = 'EXTENSION_OFFLINE';
    public const DND_NOT_ALLOWED = 'DND_NOT_ALLOWED';
    public const FORWARDING_NOT_ALLOWED = 'FORWARDING_NOT_ALLOWED';
    public const INTERNAL_ERROR = 'INTERNAL_ERROR';
    public const SERVICE_UNAVAILABLE = 'SERVICE_UNAVAILABLE';

    private function __construct()
    {
    }
}
