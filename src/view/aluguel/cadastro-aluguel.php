<?php
/** @var \model\Aluguel $aluguel */
/** @var \model\Cliente[] $clientes */
/** @var \model\Veiculo[] $veiculos */
/** @var \model\Funcionario[] $funcionarios */
?>
<!doctype html>
<html lang="pt-br">
<head>
    <?php require_once __DIR__ . '/../templates/template-head.php' ?>
    <title>Registrar Aluguel - Locadora</title>
</head>
<body>
<?php require_once __DIR__ . '/../templates/template-menu.php' ?>

<div class="conteudo-principal container mt-3">
    <h1><i class="bi bi-clipboard-plus-fill"></i> Registrar Aluguel</h1>

    <form id="formAluguel" action="<?= BASE_URL . '/alugueis/cadastrar' ?>" method="POST">
        <input type="hidden" name="id" value="<?= htmlspecialchars($aluguel->getId() ?? '') ?>">

        <div class="mb-3">
            <label for="id_cliente" class="form-label">Cliente</label>
            <select id="id_cliente" name="id_cliente" class="form-control">
                <option value="">Selecione um cliente...</option>
                <?php foreach ($clientes as $cliente) : ?>
                    <option value="<?= $cliente->getId() ?>"><?= htmlspecialchars($cliente->getNome()) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="mb-3">
            <label for="id_veiculo" class="form-label">Veículo</label>
            <select id="id_veiculo" name="id_veiculo" class="form-control">
                <option value="">Selecione um veículo...</option>
                <?php foreach ($veiculos as $veiculo) : ?>
                    <option value="<?= $veiculo->getId() ?>">
                        <?= htmlspecialchars($veiculo->getMarca() . ' ' . $veiculo->getModelo() . ' - ' . $veiculo->getPlaca()) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="mb-3">
            <label for="id_funcionario" class="form-label">Funcionário Responsável</label>
            <select id="id_funcionario" name="id_funcionario" class="form-control">
                <option value="">Selecione um funcionário...</option>
                <?php foreach ($funcionarios as $funcionario) : ?>
                    <option value="<?= $funcionario->getId() ?>"><?= htmlspecialchars($funcionario->getNome()) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="mb-3">
            <label for="data_inicio" class="form-label">Data de Início</label>
            <input id="data_inicio" name="data_inicio" type="date" class="form-control">
        </div>
        <div class="mb-3">
            <label for="data_fim" class="form-label">Data de Devolução</label>
            <input id="data_fim" name="data_fim" type="date" class="form-control">
        </div>

        <div class="d-flex justify-content-between">
            <button type="submit" class="btn btn-success"><i class="bi bi-check-lg"></i> Registrar</button>
            <a href="<?= BASE_URL . '/alugueis' ?>" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Voltar</a>
        </div>
    </form>
</div>

<?php require_once __DIR__ . '/../templates/template-rodape.php' ?>
</body>
</html>