<?php

declare(strict_types=1);

namespace WonitTecnologia\Interage\V2;

/**
 * Marca o campo ausente nas alterações parciais (PATCH de contato e de ramal, PUT de desvios),
 * em que a API distingue três estados: ausente (fica como está), null (limpa ou desliga) e um
 * valor. É o padrão desses parâmetros: basta não passar o campo.
 *
 *     new ContactUpdate(email: 'joao@empresa.com', company: null); // troca o e-mail, limpa a empresa
 */
enum Absent
{
    case Field;
}
