<?php
$nomeArea = $nomeArea ?? null;
$area = $area ?? "";
$campos = [];

$configEditar = $configEditar ?? [
    "camposBD" => [],
    "camposFormulario" => [],
    "camposTipo" => [],
    "camposDescricao" => [],
    "valoresSelecao" => [],
    "funcaoEditar" => null,
    "funcaoObterId" => null
];

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$dados = $configEditar['funcaoObterId']($id);
$camposPreenchidos = array_intersect(array_values($configEditar['camposBD']), array_keys($dados));
?>

<div class="w-100 bg-light p-3 rounded shadow-sm">
    <div class="d-flex flow-row justify-content-between align-items-center">
        <h2 class="m-0 fs-2 fw-bolder text-secondary">Editar</h2>    
        <p class="m-0 badge p-2 bg-primary fw-bolder"><?= $nomeArea ?></p>
    </div>
    <form class="mt-4" action="" method="post">
        <?php $indiceSelecao = 0; ?>
        <?php foreach ($configEditar['camposBD'] as $indice => $campoBD): ?>
            <div class="mb-3">
                <label
                    for="<?= $campoBD ?>"
                    class="form-label fw-bolder text-secondary">
                    <?= $configEditar['camposFormulario'][$indice] ?>
                </label>

                <?php 
                    $campoObrigatorio = true;
                    $campoTipo = $configEditar['camposTipo'][$indice];
                    if (strpos($campoTipo, "--opcional") !== false) {
                        $campoTipo = str_replace('--opcional', "", $campoTipo);
                        $campoObrigatorio = false;
                    }
                ?>

                <?php if ($campoTipo === "select" && isset($configEditar['valoresSelecao'][$indiceSelecao])): ?>
                    <select class="form-select" name="<?= $campoBD ?>" id="<?= $campoBD ?>" <?= $campoObrigatorio ? "required" : "" ?>>
                        <?php foreach ($configEditar['valoresSelecao'][$indiceSelecao] as $valor): ?>
                            <option value="<?= $valor ?>" <?= ($dados[$campoBD] ?? null) === $valor ? "selected" : "" ?>>
                                <?= ucfirst($valor) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <?php $indiceSelecao++; ?>
                <?php else: ?>
                    <input
                        type="<?= $campoTipo ?>"
                        class="form-control bg-white" id="<?= $campoBD ?>" name="<?= $campoBD ?>"
                        placeholder="<?= $configEditar['camposDescricao'][$indice]?>"
                        <?= $campoObrigatorio ? "required" : "" ?>
                        <?= in_array($campoBD, $camposPreenchidos) ? "value=$dados[$campoBD]" : "" ?>
                    >
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
        <button type="submit" class="btn btn-secondary mt-2 w-100">Atualizar informações</button>
    </form>
</div>