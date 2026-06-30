<?php /** @var \model\Pagamento $pagamento */ ?>
<!doctype html>
<html lang="pt-br">
<head>
    <?php require_once __DIR__ . '/../templates/template-head.php' ?>
    <title>Pagamento #<?= $pagamento->getId() ?> - Locadora</title>
</head>
<body>
<?php require_once __DIR__ . '/../templates/template-menu.php' ?>

<div class="conteudo-principal container mt-3">
    <div class="card">
        <div class="card-header"><h4><i class="bi bi-cash-coin"></i> Pagamento #<?= $pagamento->getId() ?></h4></div>
        <div class="card-body">
            <p><strong>Aluguel:</strong> #<?= $pagamento->getAluguel()->getId() ?></p>
            <p><strong>Cliente:</strong> <?= htmlspecialchars($pagamento->getAluguel()->getCliente()->getNome()) ?></p>
            <p><strong>Valor:</strong> R$ <?= number_format($pagamento->getValor(), 2, ',', '.') ?></p>
            <p><strong>Data:</strong> <?= $pagamento->getDataPagamento()->format('d/m/Y') ?></p>
            <p><strong>Forma:</strong> <?= htmlspecialchars($pagamento->getFormaPagamento()) ?></p>
        </div>
    </div>
    <div class="mt-3">
        <a href="<?= BASE_URL . '/pagamentos' ?>" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Voltar
        </a>
    </div>
</div>

<?php require_once __DIR__ . '/../templates/template-rodape.php' ?>
</body>
</html>