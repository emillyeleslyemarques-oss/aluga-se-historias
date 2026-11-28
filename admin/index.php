<!DOCTYPE html>
<html lang="pt-br" class="h-100">
<?php
    require_once __DIR__ . "/links.php";

    $tituloPagina = "Dashboard";
    $linkIcone = "../assets/img/icone-dashboard.svg";

    include_once __DIR__ . "/../includes/cabeca.php"
?>
<body class="h-100 d-flex flex-row justify-content-start" style="background-color: #0000001a;">
    <?php include_once __DIR__ . "/includes/sidebar.php" ?>

    <?php include_once __DIR__ . "/../includes/scripts.php"; ?>
</body>
</html>