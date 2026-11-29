<?php
$nomeArea = $nomeArea ?? null;
$area = $area ?? "";

$configInserir = $configInserir ?? [
    "camposBD" => [],
    "camposFormulario" => [],
    "camposTipo" => [],
    "camposDescricao" => [],
    "valoresSelecao" => [],
    "funcaoInserir" => null
];

if ($_SERVER['REQUEST_METHOD'] === "POST") {
    
}

?>

<div class="w-100 bg-light p-3 rounded shadow-sm">
    <div class="d-flex flow-row justify-content-between align-items-center">
        <h2 class="m-0 fs-2 fw-bolder text-secondary">Inserir novo registro</h2>    
        <p class="m-0 badge p-2 bg-primary fw-bolder"><?= $nomeArea ?></p>
    </div>
    <form class="mt-4" action="" method="post">
        <?php $indiceSelecao = 0; ?>
        <?php foreach ($configInserir['camposBD'] as $indice => $campoBD): ?>
            <div class="mb-3">
                <label
                    for="<?= $campoBD ?>"
                    class="form-label fw-bolder text-secondary">
                    <?= $configInserir['camposFormulario'][$indice] ?>
                </label>
                <?php if ($configInserir['camposTipo'][$indice] === "select" && isset($configInserir['valoresSelecao'][$indiceSelecao])): ?>
                    <select class="form-select" name="<?= $campoBD ?>" id="<?= $campoBD ?>">
                        <option selected disabled><?= $configInserir['camposDescricao'][$indice] ?></option>
                        <?php foreach ($configInserir['valoresSelecao'][$indiceSelecao] as $valor): ?>
                            <option value="<?= $valor ?>">
                                <?= ucfirst($valor) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <?php $indiceSelecao++; ?>
                <?php else: ?>
                    <input
                        type="<?= $configInserir['camposTipo'][$indice] ?>"
                        class="form-control" id="<?= $campoBD ?>"
                        placeholder="<?= $configInserir['camposDescricao'][$indice] ?>"
                    >
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
        <button type="submit" class="btn btn-secondary mt-2 w-100">Inserir novo registro</button>
    </form>
</div>