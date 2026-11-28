<!DOCTYPE html>
<html lang="pt-br" class="h-100">
<?php
    require_once __DIR__ . "/links.php";

    $tituloPagina = "Dashboard";
    $linkIcone = "../assets/img/icone-dashboard.svg";
    $areaInput = filter_input(INPUT_GET, 'area', FILTER_SANITIZE_URL);

    switch ($areaInput) {
        case 'usuarios':
            break;
        case 'livros':
            break;
        case 'generos':
            break;
        case 'locacoes':
            break;
        default: 
            break;
    }

    include_once __DIR__ . "/../includes/cabeca.php"
?>
<body class="h-100 d-flex flex-row justify-content-start" style="background-color: #0000001a;">
    <?php include_once __DIR__ . "/includes/sidebar.php" ?>

    <?php include_once __DIR__ . "/../includes/scripts.php"; ?>
</body>
</html>