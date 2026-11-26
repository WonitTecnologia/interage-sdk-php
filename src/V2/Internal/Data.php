<?php

declare(strict_types=1);

namespace WonitTecnologia\Interage\V2\Internal;

use WonitTecnologia\Interage\Exception\UnexpectedResponseException;

/**
 * Leitura tipada dos arrays decodificados da API, usada pelos fromArray() dos modelos, e a
 * regra do omitempty usada pelos toArray(). Campo obrigatório ausente vira o valor zero do tipo
 * (como no SDK Go); campo que a API devolve como null fica null.
 *
 * @internal Não faz parte da API pública do SDK.
 */
final class Data
{
    /** @param array<mixed> $d */
    public static function string(array $d, string $k): string
    {
        return isset($d[$k]) ? (string) $d[$k] : '';
    }

    /** @param array<mixed> $d */
    public static function nullableString(array $d, string $k): ?string
    {
        return isset($d[$k]) ? (string) $d[$k] : null;
    }

    /** @param array<mixed> $d */
    public static function int(array $d, string $k): int
    {
        return isset($d[$k]) ? (int) $d[$k] : 0;
    }

    /** @param array<mixed> $d */
    public static function nullableInt(array $d, string $k): ?int
    {
        return isset($d[$k]) ? (int) $d[$k] : null;
    }

    /** @param array<mixed> $d */
    public static function float(array $d, string $k): float
    {
        return isset($d[$k]) ? (float) $d[$k] : 0.0;
    }

    /** @param array<mixed> $d */
    public static function nullableFloat(array $d, string $k): ?float
    {
        return isset($d[$k]) ? (float) $d[$k] : null;
    }

    /** @param array<mixed> $d */
    public static function bool(array $d, string $k): bool
    {
        return isset($d[$k]) && (bool) $d[$k];
    }

    /** @param array<mixed> $d */
    public static function nullableBool(array $d, string $k): ?bool
    {
        return isset($d[$k]) ? (bool) $d[$k] : null;
    }

    /**
     * Data obrigatória: ausente ou inválida é resposta fora do contrato.
     *
     * @param array<mixed> $d
     */
    public static function date(array $d, string $k): \DateTimeImmutable
    {
        $date = self::nullableDate($d, $k);
        if ($date === null) {
            throw new UnexpectedResponseException(sprintf('interage: campo de data "%s" ausente na resposta', $k));
        }
        return $date;
    }

    /** @param array<mixed> $d */
    public static function nullableDate(array $d, string $k): ?\DateTimeImmutable
    {
        if (!isset($d[$k]) || $d[$k] === '') {
            return null;
        }
        return self::toDate($d[$k]);
    }

    /**
     * Datas da API (RFC 3339, com o fuso do cliente) podem ter até 9 casas de fração de
     * segundo; o PHP aceita 6 — o excedente é truncado.
     */
    public static function toDate(mixed $valor): \DateTimeImmutable
    {
        $texto = (string) preg_replace('/(\.\d{6})\d+/', '$1', (string) $valor);
        try {
            return new \DateTimeImmutable($texto);
        } catch (\Exception $e) {
            throw new UnexpectedResponseException(sprintf('interage: data inválida na resposta: "%s"', (string) $valor), 0, $e);
        }
    }

    /**
     * Objeto obrigatório: ausente vira objeto vazio (os campos dele com o valor zero).
     *
     * @param array<mixed> $d
     * @return array<mixed>
     */
    public static function object(array $d, string $k): array
    {
        return isset($d[$k]) && is_array($d[$k]) ? $d[$k] : [];
    }

    /**
     * @template T
     * @param array<mixed>              $d
     * @param callable(array<mixed>): T $map
     * @return T|null
     */
    public static function nullableObject(array $d, string $k, callable $map): mixed
    {
        return isset($d[$k]) && is_array($d[$k]) ? $map($d[$k]) : null;
    }

    /**
     * Lista: de objetos (com $map) ou de valores simples. Ausente vira [].
     *
     * @param array<mixed> $d
     * @return list<mixed>
     */
    public static function list(array $d, string $k, ?callable $map = null): array
    {
        if (!isset($d[$k]) || !is_array($d[$k])) {
            return [];
        }
        $out = [];
        foreach ($d[$k] as $item) {
            $out[] = $map === null ? $item : $map($item);
        }
        return $out;
    }

    /**
     * @param array<mixed> $d
     * @return list<mixed>|null
     */
    public static function nullableList(array $d, string $k, ?callable $map = null): ?array
    {
        return isset($d[$k]) && is_array($d[$k]) ? self::list($d, $k, $map) : null;
    }

    /**
     * Objeto JSON livre ou mapa (ex.: custom_info). Ausente vira [].
     *
     * @param array<mixed> $d
     * @return array<string, mixed>
     */
    public static function map(array $d, string $k, ?callable $map = null): array
    {
        if (!isset($d[$k]) || !is_array($d[$k])) {
            return [];
        }
        if ($map === null) {
            return $d[$k];
        }
        $out = [];
        foreach ($d[$k] as $chave => $item) {
            $out[(string) $chave] = $map($item);
        }
        return $out;
    }

    /**
     * @param array<mixed> $d
     * @return array<string, mixed>|null
     */
    public static function nullableMap(array $d, string $k, ?callable $map = null): ?array
    {
        return isset($d[$k]) && is_array($d[$k]) ? self::map($d, $k, $map) : null;
    }

    /**
     * A regra do omitempty: null, "", 0, false e [] não vão no corpo.
     */
    public static function empty(mixed $v): bool
    {
        return $v === null || $v === '' || $v === 0 || $v === 0.0 || $v === false || $v === [];
    }
}
