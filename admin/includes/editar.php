<?php
$nomeArea = $nomeArea ?? null;
$area = $area ?? "";
$campos = [];

require_once __DIR__ . '/salvarArquivo.php';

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

if ($_SERVER['REQUEST_METHOD'] === "POST") {
    $indiceSelecao = 0;
    foreach ($configEditar['camposBD'] as $indice => $campoBD) {
        $campoTipo = $configEditar['camposTipo'][$indice];
        $campoObrigatorio = strpos($campoTipo, "--opcional") === false;
        $campoTipo = str_replace('--opcional', '', $campoTipo);

        if ($campoTipo === 'file') {
            $arquivoAtual = $dados[$campoBD] ?? null;
            $arquivoNovo = salvarArquivo($campoBD, !$campoObrigatorio || !empty($arquivoAtual));
            $campos[] = $arquivoNovo ?? $arquivoAtual;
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

    if (!is_callable($configEditar['funcaoEditar'])) {
        throw new LogicException('A função de edição não foi configurada corretamente.');
    }

    $configEditar['funcaoEditar']($id, ...$campos);
    header("location:../admin/index.php?area=$area");
    exit;
}

?>

<div class="w-100 bg-light p-3 rounded shadow-sm">
    <div class="mt-2 d-flex flow-row justify-content-between align-items-center">
        <h2 class="m-0 fs-2 fw-bolder text-secondary">Editar <span class="text-primary"><?= $dados[$configEditar['camposBD'][0]] ?></span></h2>    
        <p class="m-0 badge p-2 bg-primary fw-bolder"><?= $nomeArea ?></p>
    </div>
    <form class="mt-4" action="" method="post" enctype="multipart/form-data">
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
                    $arquivoAtual = $dados[$campoBD] ?? null;
                    $campoArquivoObrigatorio = $campoObrigatorio && ($campoTipo !== 'file' || empty($arquivoAtual));
                ?>

                <?php if ($campoTipo === "select" && isset($configEditar['valoresSelecao'][$indiceSelecao])): ?>
                    <?php
                        $opcoes = $configEditar['valoresSelecao'][$indiceSelecao];
                        $opcoesAssociativas = array_keys($opcoes) !== range(0, count($opcoes) - 1);
                    ?>
                    <select class="form-select" name="<?= $campoBD ?>" id="<?= $campoBD ?>" <?= $campoObrigatorio ? "required" : "" ?>>
                        <?php foreach ($opcoes as $valor => $rotulo): ?>
                            <?php
                                $valorOpcao = $opcoesAssociativas ? $valor : $rotulo;
                                $valorSalvo = $opcoesAssociativas ? $rotulo : $valorOpcao;
                            ?>
                            <option value="<?= htmlspecialchars((string) $valorOpcao, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>" <?= (string) ($dados[$campoBD] ?? '') === (string) $valorSalvo ? "selected" : "" ?>>
                                <?= htmlspecialchars(ucfirst((string) $valorOpcao), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <?php $indiceSelecao++; ?>
                <?php elseif ($campoTipo === "textarea"): ?>
                    <textarea style="min-height: 200px;" class="form-control" name="<?= $campoBD ?>" id="<?= $campoBD ?>" <?= $campoObrigatorio ? "required" : "" ?>><?= $dados[$campoBD] ?></textarea>
                <?php else: ?>
                    <input
                        type="<?= $campoTipo ?>"
                        class="form-control bg-white" id="<?= $campoBD ?>" name="<?= $campoBD ?>"
                        placeholder="<?= $configEditar['camposDescricao'][$indice]?>"
                        <?= $campoArquivoObrigatorio ? "required" : "" ?>
                        <?= $campoTipo !== 'file' && in_array($campoBD, $camposPreenchidos, true) ? 'value="' . htmlspecialchars((string) $dados[$campoBD], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '"' : '' ?>
                    >
                    <?php if ($campoTipo === 'file' && !empty($arquivoAtual)): ?>
                        <small class="form-text text-muted">Arquivo atual: <?= htmlspecialchars((string) $arquivoAtual, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></small>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
        <button type="submit" class="btn btn-primary mt-2 w-100">Atualizar informações</button>
    </form>
    <a href="/admin/index.php?area=<?= $area ?>" class="btn btn-outline-secondary mt-2 w-100">Voltar à tabela</a>
</div>