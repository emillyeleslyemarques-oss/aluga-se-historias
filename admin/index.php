<!DOCTYPE html>
<html lang="pt-br" class="h-100">
<?php
    require_once __DIR__ . "/../src/usuario_crud.php";
    require_once __DIR__ . "/../conexao.php";
    require_once __DIR__ . "/links.php";

    $tituloPagina = "Dashboard";
    $linkIcone = "../assets/img/icone-dashboard.svg";
    
    $areaInclude = null;
    $areaInput = filter_input(INPUT_GET, 'area', FILTER_SANITIZE_URL);
    $metodoInput = filter_input(INPUT_GET, 'metodo', FILTER_SANITIZE_URL);

    switch ($areaInput) {
        case 'usuarios':
            $nomeArea = "Usuários";
            $colunasTabela = ["Operações", "Nome", "Email", "Tipo de Usuário"];
            $colunas = ['_operacoes', 'nomeCompleto', 'email', 'tipoUsuario'];
            $linhas = buscarUsuarios($conexao);

            $areaInclude = "../admin/includes/visualizar.php";
            break;
        case 'livros':
            break;
        case 'generos':
            break;
        case 'locacoes':
            break;
        default: 
            $areaInclude = "../admin/includes/inicio.php";
            break;
    }

    include_once __DIR__ . "/../includes/cabeca.php"
?>
<body class="admin-layout h-100 d-flex flex-row justify-content-start" style="background-color: #0000001a;">
    <?php include_once __DIR__ . "/includes/sidebar.php" ?>
    
    <main id="conteudo" class="admin-content container d-flex flex-column gap-3 px-4 py-4 bg-transparent">
        <?php include $areaInclude; ?>
    </main>

    <?php include_once __DIR__ . "/../includes/scripts.php"; ?>
</body>
</html>