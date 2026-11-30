<article class="admin-sidebar d-flex flex-column flex-shrink-0 p-3 bg-light" id="sidebar">
    <a href="/admin/index.php" class="d-flex align-items-center mb-3 mb-md-0 me-md-auto link-dark text-decoration-none">
      <i class="bi bi-grid-1x2-fill fs-3 text-primary"></i>
      <span class="fs-3 fw-bold ms-2 text-secondary">Dashboard</span>
    </a>
    <hr>
    <ul class="nav nav-pills flex-column mb-auto gap-2">
      <li>
        <a href="/admin/index.php?area=inicio" class="nav-link text-secondary">
          <i class="bi bi-house-fill fs-5"></i>
          <span class="ms-2 fs-6">Início</span>
        </a>
      </li>
      <?php if($_SESSION['tipoUsuario'] === "admin"): ?>
        <li>
          <a href="/admin/index.php?area=usuarios" class="nav-link text-secondary">
            <i class="bi bi-people-fill fs-5"></i>
            <span class="ms-2 fs-6">Usuários</span>
          </a>
        </li>
      <?php endif; ?>
      <li>
        <a href="/admin/index.php?area=livros" class="nav-link text-secondary">
          <i class="bi bi-book fs-5"></i>
          <span class="ms-2 fs-6">Livros</span>
        </a>
      </li>
      <li>
        <a href="/admin/index.php?area=generos" class="nav-link text-secondary">
          <i class="bi bi-list fs-5"></i>
          <span class="ms-2 fs-6">Gêneros</span>
        </a>
      </li>
      <li>
        <a href="/admin/index.php?area=locacoes" class="nav-link text-secondary">
          <i class="bi bi-list fs-5"></i>
          <span class="ms-2 fs-6">Locações</span>
        </a>
      </li>
    </ul>
    <hr>
    <div class="dropdown">
      <a href="#" class="d-flex align-items-center link-dark text-decoration-none dropdown-toggle" id="dropdownUser" data-bs-toggle="dropdown" aria-expanded="false">
        <div class="d-flex justify-content-center align-items-center border border-1 border-primary rounded-circle fs-6 fw-normal text-primary" style="width: 36px; height:36px;"><i class="bi bi-person"></i></div>
        <strong class="ms-2 fw-normal"><?= $_SESSION['nomeCompleto'] ?></strong>
      </a>
      <ul class="dropdown-menu text-small shadow" aria-labelledby="dropdownUser">
        <li><a class="dropdown-item" href="/index.php">Voltar ao começo</a></li>
        <li><a class="dropdown-item" href="/admin/encerrar.php">Sair</a></li>
      </ul>
    </div>
</article>