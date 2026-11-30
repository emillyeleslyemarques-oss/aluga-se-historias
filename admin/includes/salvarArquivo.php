<?php

function salvarArquivo(string $campoBD, bool $opcional): ?string
{
    $tiposPermitidos = [
        'caminhoImagem' => [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp'
        ],
        'caminhoPdf' => [
            'application/pdf' => 'pdf'
        ]
    ];
    $diretorios = [
        'caminhoImagem' => 'imagens-bd',
        'caminhoPdf' => 'pdfs-bd'
    ];

    if (!isset($tiposPermitidos[$campoBD])) {
        throw new LogicException("O campo '{$campoBD}' não possui tipos de arquivo configurados.");
    }

    $arquivo = $_FILES[$campoBD] ?? null;
    if (!is_array($arquivo) || !isset($arquivo['error']) || $arquivo['error'] === UPLOAD_ERR_NO_FILE) {
        if ($opcional) {
            return null;
        }
        throw new UnexpectedValueException("Selecione um arquivo para o campo '{$campoBD}'.");
    }

    if ($arquivo['error'] !== UPLOAD_ERR_OK) {
        throw new RuntimeException("O upload do campo '{$campoBD}' falhou.");
    }

    if (!isset($arquivo['tmp_name']) || !is_string($arquivo['tmp_name']) || !is_uploaded_file($arquivo['tmp_name'])) {
        throw new RuntimeException("O arquivo enviado para '{$campoBD}' é inválido.");
    }

    // Valida o conteúdo real do arquivo, não a extensão informada pelo navegador.
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($arquivo['tmp_name']);
    if (!is_string($mime) || !isset($tiposPermitidos[$campoBD][$mime])) {
        throw new UnexpectedValueException("O formato do arquivo enviado para '{$campoBD}' não é permitido.");
    }

    $diretorioRelativo = $diretorios[$campoBD];
    $diretorio = dirname(__DIR__, 2) . DIRECTORY_SEPARATOR . $diretorioRelativo;
    // Cria a pasta de destino quando necessário.
    if (!is_dir($diretorio) && !mkdir($diretorio, 0775, true) && !is_dir($diretorio)) {
        throw new RuntimeException("Não foi possível criar o diretório '{$diretorioRelativo}'.");
    }

    // Um nome aleatório evita colisões e não reutiliza nomes enviados pelo cliente.
    $nomeArquivo = bin2hex(random_bytes(16)) . '.' . $tiposPermitidos[$campoBD][$mime];
    if (!move_uploaded_file($arquivo['tmp_name'], $diretorio . DIRECTORY_SEPARATOR . $nomeArquivo)) {
        throw new RuntimeException("Não foi possível salvar o arquivo do campo '{$campoBD}'.");
    }

    return $diretorioRelativo . '/' . $nomeArquivo;
}
