<?php
$colunasTabela = $colunasTabela ?? [];
$colunas = $colunas ?? [];
$linhas = $linhas ?? [];
?>

<div class="table-responsive p-3 rounded bg-light shadow-sm">
    <table class="table table-borderless table-light table-hover table-striped">
        <thead>
            <tr>
                <?php foreach ($colunasTabela as $colunaTabela): ?>
                    <th class="text-secondary"><?= htmlspecialchars($colunaTabela, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></th>
                <?php endforeach; ?>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($linhas as $linha): ?>
                <tr>
                    <?php foreach ($colunas as $coluna): ?>
                        <?php if ($coluna === "_operacoes"): ?>
                            <td>
                                <a class="btn btn-primary" href=""><i class="bi bi-pencil"></i> Editar</a>
                                <a class="btn btn-white" href=""><i class="bi bi-trash"></i> Deletar</a>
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