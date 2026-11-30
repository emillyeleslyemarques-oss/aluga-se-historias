<?php
require_once __DIR__ . "/../src/auth.php";
encerrarSessao();
header("location:../index.php");
exit;