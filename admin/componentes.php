<?php

function carregarConfiguracaoComponente(string $area, string $metodo): array
{
    $jsonComponentes = file_get_contents(__DIR__ . '/configComponentes.json');
    if ($jsonComponentes === false) {
        throw new RuntimeException('Não foi possível carregar as configurações dos componentes.');
    }

    $configComponentes = json_decode($jsonComponentes, true, 512, JSON_THROW_ON_ERROR);
    $metodoConfiguracao = in_array($metodo, ['inserir', 'editar', 'deletar'], true)
        ? $metodo
        : 'visualizar';

    return $configComponentes[$area][$metodoConfiguracao] ?? [];
}
