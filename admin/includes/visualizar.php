<?php
$nomeArea = $nomeArea ?? null;
$area = $area ?? "";

$configVisualizar = $configVisualizar ?? [
    "colunasTabela" => [],
    "colunas" => [],
    "linhas" => []
];

?>

<div class="table-responsive p-3 rounded bg-light shadow-sm">
    <h2 class="mt-2 fs-2 fw-bolder text-secondary">Tabela de <?= $nomeArea ?></h2>
    <hr>
    <table class="table table-borderless table-light table-hover table-striped">
        <thead>
            <tr>
                <?php foreach ($configVisualizar["colunasTabela"] ?? [] as $colunaTabela): ?>
                    <th class="text-secondary"><?= htmlspecialchars($colunaTabela, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></th>
                <?php endforeach; ?>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($configVisualizar["linhas"] ?? [] as $linha): ?>
                <tr>
                    <?php foreach ($configVisualizar['colunas'] ?? [] as $coluna): ?>
                        <?php if ($coluna === "_operacoes"): ?>
                            <td class="d-flex flex-row flex-wrap gap-2">
                                <a class="btn btn-primary" href="/admin/index.php?area=<?= $area ?>&metodo=editar&id=<?= $linha['id'] ?>"><i class="bi bi-pencil"></i> Editar</a>
                                <?php if(count($configVisualizar['linhas']) > 1):  ?>
                                    <a class="btn btn-outline-secondary" href="/admin/index.php?area=<?= $area ?>&  metodo=deletar&id=<?= $linha['id'] ?>"><i class="bi bi-trash"></i> Deletar</a>
                                <?php endif; ?>
                            </td>
                            <?php continue; ?>
                        <?php endif; ?>
                        <td><?= $linha[$coluna]; ?></td>
                    <?php endforeach; ?>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<div class="w-100 d-flex justify-content-between align-items-center bg-light px-3 py-2 rounded shadow-sm">
    <a href="/admin/index.php?area=<?= $area ?>&metodo=inserir" class="btn btn-outline-secondary fs-6">
        <i class="bi bi-plus"></i>
        Inserir novo registro
    </a>
    <?php if (isset($nomeArea)): ?>
        <p class="m-0 fs-6 fw-bolder text-secondary">
            <?= $nomeArea ?> 
            <span class="rounded ms-1 px-2 py-1 fs-6 fw-light badge bg-primary text-white"><?= count($configVisualizar["linhas"] ?? []) ?></span></p>
    <?php endif; ?>
</div>