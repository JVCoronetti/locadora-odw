<?php /** @var \model\Aluguel $aluguel */ ?>
<!doctype html>
<html lang="pt-br">
<head>
    <?php require_once __DIR__ . '/../templates/template-head.php' ?>
    <title>Aluguel #<?= $aluguel->getId() ?> - Locadora</title>
</head>
<body>
<?php require_once __DIR__ . '/../templates/template-menu.php' ?>

<div class="conteudo-principal container mt-3">
    <div class="card">
        <div class="card-header"><h4><i class="bi bi-clipboard-check-fill"></i> Aluguel #<?= $aluguel->getId() ?></h4></div>
        <div class="card-body">
            <p><strong>Cliente:</strong> <?= htmlspecialchars($aluguel->getCliente()->getNome()) ?></p>
            <p><strong>Veículo:</strong> <?= htmlspecialchars($aluguel->getVeiculo()->getMarca() . ' ' . $aluguel->getVeiculo()->getModelo()) ?></p>
            <p><strong>Placa:</strong> <?= htmlspecialchars($aluguel->getVeiculo()->getPlaca()) ?></p>
            <p><strong>Funcionário:</strong> <?= htmlspecialchars($aluguel->getFuncionario()->getNome()) ?></p>
            <p><strong>Data Início:</strong> <?= $aluguel->getDataInicio()->format('d/m/Y') ?></p>
            <p><strong>Data Devolução:</strong> <?= $aluguel->getDataFim()->format('d/m/Y') ?></p>
        </div>
    </div>
    <div class="mt-3">
        <a href="<?= BASE_URL . '/alugueis' ?>" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Voltar
        </a>
    </div>
</div>

<?php require_once __DIR__ . '/../templates/template-rodape.php' ?>
</body>
</html>