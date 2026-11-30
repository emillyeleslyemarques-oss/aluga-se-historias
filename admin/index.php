<!DOCTYPE html>
<html lang="pt-br" class="h-100">
<?php
    require_once __DIR__ . "/../src/usuario_crud.php";
    require_once __DIR__ . "/../src/livro_crud.php";
    require_once __DIR__ . "/../src/genero_crud.php";
    require_once __DIR__ . "/../conexao.php";
    require_once __DIR__ . "/links.php";

    $tituloPagina = "Dashboard";
    $linkIcone =  "../assets/img/icone-dashboard.svg";
    
    $componente = null;
    $area = filter_input(INPUT_GET, 'area', FILTER_SANITIZE_URL) ?? "";
    $metodo = filter_input(INPUT_GET, 'metodo', FILTER_SANITIZE_URL) ?? "";
    $configInserir = [];
    $configEditar = [];
    $configDeletar = [];
    $configVisualizar = [];

    switch ($area) {
        case "usuarios":
            $nomeArea = "Usuários";
            switch ($metodo) {
                case 'inserir':
                    $configInserir['camposBD'] = ['nomeCompleto', 'email', 'senha', 'dataDeNascimento', 'tipoUsuario', 'sexo', 'telefone'];
                    $configInserir['camposFormulario'] = ['Nome Completo:', 'E-mail:', 'Senha:', 'Data de Nascimento:', 'Tipo de Usuário:', 'Sexo:', 'Telefone (opcional):'];
                    $configInserir['camposTipo'] = ['text', 'email', 'password', 'date', 'select', 'select', 'tel--opcional'];
                    $configInserir['valoresSelecao'] = [['admin', 'editor', 'cliente'], ['masculino', 'feminino']];
                    $configInserir['camposDescricao'] = ['Digite o nome completo', 'Digite o e-mail', 'Digite a senha', '', 'Selecione o nível de acesso', 'Selecione o sexo do usuário', 'Digite o telefone'];
                    
                    $configInserir['funcaoInserir'] = function (...$campos) use ($conexao): void {
                        $campos[6] = $campos[6] === '' ? null : $campos[6];
                        cadastrarUsuario($conexao, ...$campos);
                    };

                    $componente = '/includes/inserir.php';
                    break;
                case 'editar':
                    $configEditar['camposBD'] = ['nomeCompleto', 'email', 'senha', 'dataDeNascimento', 'tipoUsuario', 'sexo', 'telefone'];
                    $configEditar['camposFormulario'] = ['Nome Completo:', 'E-mail:', 'Senha:', 'Data de Nascimento:', 'Tipo de Usuário:', 'Sexo:', 'Telefone (opcional):'];
                    $configEditar['camposTipo'] = ['text', 'email', 'password', 'date', 'select', 'select', 'tel--opcional'];
                    $configEditar['valoresSelecao'] = [['admin', 'editor', 'cliente'], ['masculino', 'feminino']];
                    $configEditar['camposDescricao'] = ['Digite o nome completo', 'Digite o e-mail', 'Digite a senha', '', 'Selecione o nível de acesso', 'Selecione o sexo do usuário', 'Digite o telefone'];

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
                    $configVisualizar['colunasTabela'] = ['Operações', 'Nome','E-mail', 'Tipo'];
                    $configVisualizar['colunas'] = ['_operacoes', 'nomeCompleto', "email", "tipoUsuario"];
                    $configVisualizar['linhas'] = buscarUsuarios($conexao);

                    $componente = '/includes/visualizar.php';
                    break;
            }
            break;
        case "livros":
            $nomeArea = "Livros";
            switch ($metodo) {
                case 'inserir':
                    $configInserir['camposBD'] = ['titulo', 'autoria', 'editora', 'caminhoImagem', 'genero_id', 'descricao', 'anoPublicacao', 'quantPaginas', 'faixaEtaria', 'caminhoPdf'];
                    $configInserir['camposFormulario'] = ['Título:', 'Autoria:', 'Editora:', 'Imagem da capa:', 'Gênero:', 'Descrição:', 'Ano de publicação:', 'Quantidade de páginas:', 'Faixa etária:', 'PDF (opcional):'];
                    $configInserir['camposTipo'] = ['text', 'text', 'text', 'file', 'select', 'textarea--opcional', 'number--opcional', 'number--opcional', 'number--opcional', 'file--opcional'];
                    $configInserir['camposDescricao'] = ['Digite o título', 'Digite a autoria', 'Digite a editora', 'Ex.: imagens-bd/capa.png', 'Selecione o gênero', 'Digite a descrição', 'Ano de publicação', 'Quantidade de páginas', 'Faixa etária', 'Caminho do PDF'];

                    $generosPorTitulo = [];
                    foreach (buscarGeneros($conexao) as $genero) {
                        $tituloGenero = (string) $genero['titulo'];
                        $generosPorTitulo[$tituloGenero] = (int) $genero['id'];
                    }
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
                    $configEditar['camposBD'] = ['titulo', 'autoria', 'editora', 'caminhoImagem', 'genero_id', 'descricao', 'anoPublicacao', 'quantPaginas', 'faixaEtaria', 'caminhoPdf'];
                    $configEditar['camposFormulario'] = ['Título:', 'Autoria:', 'Editora:', 'Imagem da capa:', 'Gênero:', 'Descrição:', 'Ano de publicação:', 'Quantidade de páginas:', 'Faixa etária:', 'PDF (opcional):'];
                    $configEditar['camposTipo'] = ['text', 'text', 'text', 'file', 'select', 'textarea--opcional', 'number--opcional', 'number--opcional', 'number--opcional', 'file--opcional'];
                    $configEditar['camposDescricao'] = ['Digite o título', 'Digite a autoria', 'Digite a editora', 'Selecione uma nova imagem para substituir', 'Selecione o gênero', 'Digite a descrição', 'Ano de publicação', 'Quantidade de páginas', 'Faixa etária', 'Selecione um novo PDF para substituir'];

                    $generosPorTitulo = [];
                    foreach (buscarGeneros($conexao) as $genero) {
                        $tituloGenero = filter_var($genero['titulo'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
                        $generosPorTitulo[$tituloGenero] = (int) $genero['id'];
                    }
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
                    break;
                default:
                    $configVisualizar['colunasTabela'] = ['Operações', 'Título', 'Descrição', 'Autoria', "Editora", 'Gênero'];
                    $configVisualizar['colunas'] = ['_operacoes', 'titulo', "descricao", "autoria", "editora", "nome_genero"];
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
                    $configInserir['camposBD'] = ['titulo', 'descricao'];
                    $configInserir['camposFormulario'] = ['Título:', 'Descrição:'];
                    $configInserir['camposTipo'] = ["text", 'textarea--opcional'];
                    $configInserir['camposDescricao'] = ['Digite o gênero'];

                    $configInserir['funcaoInserir'] = function (...$campos) use ($conexao): void {
                        $campos[1] = $campos[1] === '' ? null : $campos[1];
                        inserirGenero($conexao, ...$campos);
                    };

                    $componente = '/includes/inserir.php';
                    break;
                case 'editar':
                    $configEditar['camposBD'] = ['titulo', 'descricao'];
                    $configEditar['camposFormulario'] = ['Título:', 'Descrição:'];
                    $configEditar['camposTipo'] = ["text", 'textarea--opcional'];
                    $configEditar['camposDescricao'] = ['Digite o gênero'];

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
                    $configVisualizar['colunasTabela'] = ['Operações', 'Título', 'Descrição'];
                    $configVisualizar['colunas'] = ['_operacoes', 'titulo', 'descricao'];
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
        <?php if (isset($componente)) include __DIR__ . $componente; else echo ''; ?>
    </main>

    <?php include_once __DIR__ . "/../includes/scripts.php"; ?>
</body>
</html>