<!DOCTYPE html>
<html lang="pt-br" class="h-100">
<?php
    require_once __DIR__ . "/../src/usuario_crud.php";
    require_once __DIR__ . "/../src/livro_crud.php";
    require_once __DIR__ . "/../src/genero_crud.php";
    require_once __DIR__ . "/../src/auth.php";
    require_once __DIR__ . "/../conexao.php";
    require_once __DIR__ . "/links.php";
    require_once __DIR__ . "/componentes.php";

    exigirLogin();
    if ($_SESSION['tipoUsuario'] === 'cliente') {
        header("location:../index.php");
        exit;
    }

    $tituloPagina = "Dashboard";
    $linkIcone =  "../assets/img/icone-dashboard.svg";
    
    $componente = null;
    $area = filter_input(INPUT_GET, 'area', FILTER_SANITIZE_URL) ?? "";
    $metodo = filter_input(INPUT_GET, 'metodo', FILTER_SANITIZE_URL) ?? "";
    $configAcao = carregarConfiguracaoComponente($area, $metodo);
    $configInserir = $configAcao['configInserir'] ?? [];
    $configEditar = $configAcao['configEditar'] ?? [];
    $configDeletar = [];
    $configVisualizar = $configAcao['configVisualizar'] ?? [];

    switch ($area) {
        case "usuarios":
            $nomeArea = "Usuários";
            switch ($metodo) {
                case 'inserir':
                    $configInserir['funcaoInserir'] = function (...$campos) use ($conexao): void {
                        $campos[6] = $campos[6] === '' ? null : $campos[6];
                        cadastrarUsuario($conexao, ...$campos);
                    };

                    $componente = '/includes/inserir.php';
                    break;
                case 'editar':
                    $configEditar['funcaoEditar'] = function (int $id, ...$campos) use ($conexao): void {
                        $campos[6] = $campos[6] === '' ? null : $campos[6];
                        atualizarConta($conexao, $id, ...$campos);
                    };

                    $configEditar['funcaoObterId'] = function (int $id) use ($conexao): array {
                        return buscarUsuarioPorId($conexao, $id);  
                    };

                    $componente = '/includes/editar.php';
                    break;
                case 'deletar':
                    $configDeletar['funcaoDeletar'] = function (int $id) use ($conexao): void { 
                        excluirConta($conexao, $id);
                    };
                    $componente = '/includes/deletar.php'; 
                    break;
                default:
                    $configVisualizar['linhas'] = buscarUsuarios($conexao);

                    $componente = '/includes/visualizar.php';
                    break;
            }
            break;
        case "livros":
            $nomeArea = "Livros";
            $generosPorTitulo = [];
            if (in_array($metodo, ['inserir', 'editar'], true)) {
                foreach (buscarGeneros($conexao) as $genero) {
                    $generosPorTitulo[(string) $genero['titulo']] = (int) $genero['id'];
                }
            }

            switch ($metodo) {
                case 'inserir':
                    $configInserir['valoresSelecao'] = [array_keys($generosPorTitulo)];

                    $configInserir['funcaoInserir'] = function (...$campos) use ($conexao, $generosPorTitulo): void {
                        $campos[4] = $generosPorTitulo[$campos[4]] ?? throw new InvalidArgumentException('Selecione um gênero válido.');
                        foreach ([5, 9] as $indice) {
                            $campos[$indice] = $campos[$indice] === '' ? null : $campos[$indice];
                        }
                        foreach ([6, 7, 8] as $indice) {
                            $campos[$indice] = $campos[$indice] === '' ? null : (int) $campos[$indice];
                        }

                        inserirLivro($conexao, ...$campos);
                    };

                    $componente = '/includes/inserir.php';
                    break;
                case 'editar':
                    $configEditar['valoresSelecao'] = [$generosPorTitulo];

                    $configEditar['funcaoEditar'] = function (int $id, ...$campos) use ($conexao, $generosPorTitulo): void {
                        $campos[4] = $generosPorTitulo[$campos[4]] ?? throw new InvalidArgumentException('Selecione um gênero válido.');
                        foreach ([5, 9] as $indice) {
                            $campos[$indice] = $campos[$indice] === '' ? null : $campos[$indice];
                        }
                        foreach ([6, 7, 8] as $indice) {
                            $campos[$indice] = $campos[$indice] === '' ? null : (int) $campos[$indice];
                        }

                        atualizarLivro($conexao, $id, ...$campos);
                    };

                    $configEditar['funcaoObterId'] = function (int $id) use ($conexao): array {
                        return buscarLivroPorId($conexao, $id);
                    };

                    $componente = '/includes/editar.php';
                    break;
                case 'deletar':
                    $configDeletar['funcaoDeletar'] = function (int $id) use ($conexao): void { 
                        deletarLivro($conexao, $id);
                    };
                    $componente = '/includes/deletar.php'; 
                    break;
                default:
                    $configVisualizar['linhas'] = buscarLivros($conexao);
                    foreach ($configVisualizar['linhas'] as $indice => $linha) {
                        if (empty($linha['descricao'])) continue;
                        $textoCurto = substr($linha['descricao'], 0, 44);
                        $configVisualizar['linhas'][$indice]['descricao'] = $textoCurto . "...";
                    }

                    $componente = '/includes/visualizar.php';
                    break;
            }
            break;
        case "generos":
            $nomeArea = "Gêneros";
            switch ($metodo) {
                case 'inserir':
                    $configInserir['funcaoInserir'] = function (...$campos) use ($conexao): void {
                        $campos[1] = $campos[1] === '' ? null : $campos[1];
                        inserirGenero($conexao, ...$campos);
                    };

                    $componente = '/includes/inserir.php';
                    break;
                case 'editar':
                    $configEditar['funcaoEditar'] = function (int $id, ...$campos) use ($conexao): void {
                        $campos[6] = $campos[6] === '' ? null : $campos[6];
                        atualizarGenero($conexao, $id, ...$campos);
                    };

                    $configEditar['funcaoObterId'] = function (int $id) use ($conexao): array {
                        return buscarGeneroPorId($conexao, $id);  
                    };

                    $componente = '/includes/editar.php';
                    break;
                case 'deletar':
                    $configDeletar['funcaoDeletar'] = function (int $id) use ($conexao): void { 
                        deletarGenero($conexao, $id);
                    };
                    $componente = '/includes/deletar.php'; 
                    break;
                default:
                    $configVisualizar['linhas'] = buscarGeneros($conexao);

                    $componente = '/includes/visualizar.php';
                    break;
            }
            break;
        case "locacoes":
            break;
        default:
            $componente = '/includes/inicio.php'; 
            break;
    }

    include_once __DIR__ . "/../includes/cabeca.php"
?>
<body class="admin-layout h-100 d-flex flex-row justify-content-start" style="background-color: #0000001a;">
    <?php include_once __DIR__ . "/includes/sidebar.php" ?>
    
    <main id="conteudo" class="admin-content container d-flex flex-column gap-3 px-4 py-4 bg-transparent">
        <?php
            try {
                if (isset($componente)) {
                    include __DIR__ . $componente;
                }
            } catch (Throwable $erro) {
                $tituloModal = 'Erro';
                $textoModal = htmlspecialchars($erro->getMessage(), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
                include __DIR__ . '/includes/modal.php';
            }
        ?>
    </main>

    <?php include_once __DIR__ . "/../includes/scripts.php"; ?>
</body>
</html>