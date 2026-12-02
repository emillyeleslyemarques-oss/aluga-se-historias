<body>

<header class="cabecalho">
    <a href="index.php" class="logo">📖 Aluga-se <span>Histórias.</span></a>
    <nav>
        <a href="index.php">Início</a>
        <a href="sobre.php">Sobre</a>
        <a href="catalogo.php">Catálogo</a>
        <?php if (in_array($_SESSION['tipoUsuario'] ?? null, ['admin', 'editor'], true)): ?>
            <a href="admin/index.php">Dashboard</a>
        <?php else: ?>
            <a href="login.php">Login</a>
        <?php endif; ?>
    </nav>
    <a href="catalogo.php" class="botao-header">Encontrar livros</a>
</header>

<main>