<?php
$nomeArea = $nomeArea ?? null;
$area = $area ?? "";
$campos = [];

require_once __DIR__ . '/salvarArquivo.php';

$configInserir = $configInserir ?? [
    "camposBD" => [],
    "camposFormulario" => [],
    "camposTipo" => [],
    "camposDescricao" => [],
    "valoresSelecao" => [],
    "funcaoInserir" => null
];

if ($_SERVER['REQUEST_METHOD'] === "POST") {
    $indiceSelecao = 0;
    foreach ($configInserir['camposBD'] as $indice => $campoBD) {
        $campoTipo = $configInserir['camposTipo'][$indice];
        $campoObrigatorio = strpos($campoTipo, "--opcional") === false;
        $campoTipo = str_replace('--opcional', '', $campoTipo);

        if ($campoTipo === 'file') {
            $campos[] = salvarArquivo($campoBD, !$campoObrigatorio);
            continue;
        }

        $valorCampo = filter_input(INPUT_POST, $campoBD, FILTER_UNSAFE_RAW);
        if (!is_string($valorCampo) && empty($valorCampo)) {
            throw new UnexpectedValueException("O campo '{$campoBD}' não foi enviado corretamente.");
        }

        if ($campoTipo === 'password') {
            $campo = password_hash($valorCampo, PASSWORD_DEFAULT);
        }
        else {
            $campo = filter_var($valorCampo, FILTER_SANITIZE_FULL_SPECIAL_CHARS);
        }

        array_push($campos, $campo);
    }

    if (!is_callable($configInserir['funcaoInserir'])) {
        throw new LogicException('A função de inserção não foi configurada corretamente.');
    }

    $configInserir['funcaoInserir'](...$campos);
    header("location:../admin/index.php?area=$area");
    exit;
}

?>

<div class="w-100 bg-light p-3 rounded shadow-sm">
    <div class="mt-2 d-flex flow-row justify-content-between align-items-center">
        <h2 class="m-0 fs-2 fw-bolder text-secondary">Inserir novo registro</h2>    
        <p class="m-0 badge p-2 bg-primary fw-bolder"><?= $nomeArea ?></p>
    </div>
    <form class="mt-4" action="" method="post" enctype="multipart/form-data">
        <?php $indiceSelecao = 0; ?>
        <?php foreach ($configInserir['camposBD'] as $indice => $campoBD): ?>
            <div class="mb-3">
                <label
                    for="<?= $campoBD ?>"
                    class="form-label fw-bolder text-secondary">
                    <?= $configInserir['camposFormulario'][$indice] ?>
                </label>

                <?php 
                    $campoObrigatorio = true;
                    $campoTipo = $configInserir['camposTipo'][$indice];
                    if (strpos($campoTipo, "--opcional") !== false) {
                        $campoTipo = str_replace('--opcional', "", $campoTipo);
                        $campoObrigatorio = false;
                    }   
                ?>

                <?php if ($campoTipo === "select" && isset($configInserir['valoresSelecao'][$indiceSelecao])): ?>
                    <select class="form-select" name="<?= $campoBD ?>" id="<?= $campoBD ?>" <?= $campoObrigatorio ? "required" : "" ?>>
                        <?php foreach ($configInserir['valoresSelecao'][$indiceSelecao] as $valor): ?>
                            <option value="<?= $valor ?>">
                                <?= ucfirst($valor) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <?php $indiceSelecao++; ?>
                <?php elseif ($campoTipo === "textarea"): ?>
                    <textarea style="min-height: 200px;" class="form-control" name="<?= $campoBD ?>" id="<?= $campoBD ?>" <?= $campoObrigatorio ? "required" : "" ?>></textarea>
                <?php else: ?>
                    <input
                        type="<?= $campoTipo ?>"
                        class="form-control bg-white" id="<?= $campoBD ?>" name="<?= $campoBD ?>"
                        placeholder="<?= $configInserir['camposDescricao'][$indice]?>"
                        <?= $campoObrigatorio ? "required" : "" ?>
                    >
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
        <button type="submit" class="btn btn-primary mt-2 w-100">Inserir novo registro</button>
    </form>
    <a href="/admin/index.php?area=<?= $area ?>" class="btn btn-outline-secondary mt-2 w-100">Voltar à tabela</a>
</div>