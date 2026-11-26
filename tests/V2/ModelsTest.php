<?php

declare(strict_types=1);

namespace WonitTecnologia\Interage\Tests\V2;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Monta cada modelo a partir dos exemplos da spec: tipo errado no gerador (int onde a API manda
 * string, objeto onde vem lista) quebra aqui. E o toArray devolve o que entrou.
 */
final class ModelsTest extends TestCase
{
    /** @return iterable<string, array{string}> */
    public static function modelos(): iterable
    {
        $definicoes = ContractTest::spec()['definitions'];
        foreach (array_keys(require __DIR__ . '/Generated/model_fields.php') as $nome) {
            if (isset($definicoes[$nome]['properties'])) {
                yield $nome => [$nome];
            }
        }
    }

    #[DataProvider('modelos')]
    public function testMontaPeloExemploDaSpec(string $nome): void
    {
        $exemplo = self::exemplo(['$ref' => '#/definitions/' . $nome], 0);
        $classe = 'WonitTecnologia\\Interage\\V2\\Model\\' . $nome;
        $modelo = $classe::fromArray($exemplo);
        self::assertInstanceOf($classe, $modelo);
        $volta = json_decode(json_encode($modelo->toArray(), JSON_THROW_ON_ERROR), true);
        foreach ($exemplo as $campo => $valor) {
            if (is_scalar($valor) && !self::ehData($valor) && array_key_exists($campo, $volta)) {
                self::assertSame($valor, $volta[$campo], "{$nome}.{$campo}");
            }
        }
    }

    private static function ehData(mixed $v): bool
    {
        return is_string($v) && preg_match('/^\d{4}-\d{2}-\d{2}T/', $v) === 1;
    }

    /** @param array<mixed> $esquema */
    private static function exemplo(array $esquema, int $nivel, string $campo = ''): mixed
    {
        if (isset($esquema['allOf'])) {
            $esquema = $esquema['allOf'][0];
        }
        if (isset($esquema['$ref'])) {
            $def = ContractTest::spec()['definitions'][substr($esquema['$ref'], strlen('#/definitions/'))];
            if (isset($def['enum'])) {
                return $def['enum'][0];
            }
            if ($nivel > 6) {
                return [];
            }
            $out = [];
            foreach ($def['properties'] ?? [] as $campo => $p) {
                $out[$campo] = self::exemplo($p, $nivel + 1, (string) $campo);
            }
            return $out;
        }
        if (array_key_exists('example', $esquema)) {
            return $esquema['example'];
        }
        return match ($esquema['type'] ?? null) {
            'array' => [self::exemplo($esquema['items'] ?? [], $nivel + 1)],
            'object' => [],
            'integer' => 1,
            'number' => 1.5,
            'boolean' => true,
            'string' => isset($esquema['enum']) ? $esquema['enum'][0] : (str_ends_with($campo, '_at') ? '2026-11-15T10:00:00-03:00' : 'x'),
            default => null,
        };
    }
}
