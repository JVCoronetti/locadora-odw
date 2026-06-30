<?php
/** @var \model\Pagamento $pagamento */
/** @var \model\Aluguel[] $alugueis */
?>
<!doctype html>
<html lang="pt-br">
<head>
    <?php require_once __DIR__ . '/../templates/template-head.php' ?>
    <title>Registrar Pagamento - Locadora</title>
</head>
<body>
<?php require_once __DIR__ . '/../templates/template-menu.php' ?>

<div class="conteudo-principal container mt-3">
    <h1><i class="bi bi-cash-stack"></i> Registrar Pagamento</h1>

    <form id="formPagamento" action="<?= BASE_URL . '/pagamentos/cadastrar' ?>" method="POST">
        <input type="hidden" name="id" value="<?= htmlspecialchars($pagamento->getId() ?? '') ?>">

        <div class="mb-3">
            <label for="id_aluguel" class="form-label">Aluguel</label>
            <select id="id_aluguel" name="id_aluguel" class="form-control">
                <option value="">Selecione um aluguel...</option>
                <?php foreach ($alugueis as $aluguel) : ?>
                    <option value="<?= $aluguel->getId() ?>">
                        #<?= $aluguel->getId() ?> - <?= htmlspecialchars($aluguel->getCliente()->getNome()) ?>
                        (<?= $aluguel->getDataInicio()->format('d/m/Y') ?> até <?= $aluguel->getDataFim()->format('d/m/Y') ?>)
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="mb-3">
            <label for="valor" class="form-label">Valor (R$)</label>
            <input id="valor" name="valor" type="number" step="0.01" class="form-control"
                   placeholder="0,00" value="<?= htmlspecialchars($pagamento->getValor() ?? '') ?>">
        </div>
        <div class="mb-3">
            <label for="data_pagamento" class="form-label">Data do Pagamento</label>
            <input id="data_pagamento" name="data_pagamento" type="date" class="form-control">
        </div>
        <div class="mb-3">
            <label for="forma_pagamento" class="form-label">Forma de Pagamento</label>
            <select id="forma_pagamento" name="forma_pagamento" class="form-control">
                <option value="">Selecione...</option>
                <option value="Dinheiro">Dinheiro</option>
                <option value="Cartao">Cartão</option>
                <option value="Pix">Pix</option>
            </select>
        </div>

        <div class="d-flex justify-content-between">
            <button type="submit" class="btn btn-success"><i class="bi bi-check-lg"></i> Registrar</button>
            <a href="<?= BASE_URL . '/pagamentos' ?>" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Voltar</a>
        </div>
    </form>
</div>

<?php require_once __DIR__ . '/../templates/template-rodape.php' ?>
</body>
</html>