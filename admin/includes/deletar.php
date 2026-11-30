<?php
$area = $area ?? "";

$configDeletar = $configDeletar ?? [
    "funcaoDeletar" => null
];

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$configDeletar['funcaoDeletar']($id);
header("location:../admin/index.php?area=$area");
exit;
?>