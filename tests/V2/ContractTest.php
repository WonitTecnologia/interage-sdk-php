<?php

declare(strict_types=1);

namespace WonitTecnologia\Interage\Tests\V2;

use PHPUnit\Framework\TestCase;
use WonitTecnologia\Interage\V2\ErrorCode;
use WonitTecnologia\Interage\V2\Internal\Routes;

/**
 * fixtures/openapi.json é o /api/public/v2/docs/openapi.json da API (docs/publicapi/v2/
 * publicv2_swagger.json no repositório da API), copiado a cada versão do SDK. Estes testes
 * falham quando o SDK e a API se afastam.
 */
final class ContractTest extends TestCase
{
    /** @return array<mixed> */
    public static function spec(): array
    {
        static $spec = null;
        return $spec ??= json_decode((string) file_get_contents(__DIR__ . '/fixtures/openapi.json'), true, 512, JSON_THROW_ON_ERROR);
    }

    public function testRotasCasamComAAPI(): void
    {
        $api = [];
        foreach (self::spec()['paths'] as $caminho => $metodos) {
            foreach (array_keys($metodos) as $m) {
                if ($m !== 'parameters') {
                    $api[] = strtoupper($m) . ' ' . substr($caminho, strlen('/public/v2'));
                }
            }
        }
        $sdk = array_map(static fn ($r): string => $r->method . ' ' . $r->path, array_values(Routes::all()));
        sort($api);
        sort($sdk);
        self::assertSame($api, $sdk);
    }

    public function testCamposDosModelosCasamComAAPI(): void
    {
        $definicoes = self::spec()['definitions'];
        /** @var array<string, list<string>> $modelos */
        $modelos = require __DIR__ . '/Generated/model_fields.php';
        $conferidos = 0;
        foreach ($modelos as $nome => $campos) {
            if (!isset($definicoes[$nome]['properties'])) {
                continue; // tipo que a spec não publica com esse nome
            }
            $api = array_keys($definicoes[$nome]['properties']);
            sort($api);
            sort($campos);
            self::assertSame($api, $campos, "campos de {$nome}");
            $conferidos++;
        }
        self::assertGreaterThan(80, $conferidos);
    }

    public function testCodigosDeErroCasamComAAPI(): void
    {
        $api = self::spec()['definitions']['ErrorCode']['enum'];
        $sdk = array_values((new \ReflectionClass(ErrorCode::class))->getConstants());
        sort($api);
        sort($sdk);
        self::assertSame($api, $sdk);
    }
}
