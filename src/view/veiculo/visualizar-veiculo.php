<?php /** @var \model\Veiculo $veiculo */ ?>
<!doctype html>
<html lang="pt-br">
<head>
    <?php require_once __DIR__ . '/../templates/template-head.php' ?>
    <title><?= htmlspecialchars($veiculo->getModelo()) ?> - Locadora</title>
</head>
<body>
<?php require_once __DIR__ . '/../templates/template-menu.php' ?>

<div class="conteudo-principal container mt-3">
    <div class="card">
        <div class="card-body">
            <div class="d-flex align-items-center mb-3">
                <?php if (!empty($veiculo->getUrlFoto())) : ?>
                    <img src="<?= $veiculo->getUrlFoto() ?>"
                         class="rounded border me-3"
                         style="width:80px;height:80px;object-fit:cover;" alt="Foto do veículo">
                <?php else : ?>
                    <div class="rounded border d-flex align-items-center justify-content-center me-3"
                         style="width:80px;height:80px;">
                        <i class="bi bi-car-front text-secondary" style="font-size:2rem;"></i>
                    </div>
                <?php endif; ?>
                <h2><?= htmlspecialchars($veiculo->getMarca() . ' ' . $veiculo->getModelo()) ?></h2>
            </div>
            <p><strong>ID:</strong> <?= $veiculo->getId() ?></p>
            <p><strong>Ano:</strong> <?= htmlspecialchars($veiculo->getAno()) ?></p>
            <p><strong>Placa:</strong> <?= htmlspecialchars($veiculo->getPlaca()) ?></p>
            <p><strong>Status:</strong>
                <span class="badge <?= $veiculo->getStatus() == 'Disponivel' ? 'bg-success' : 'bg-danger' ?>">
                    <?= htmlspecialchars($veiculo->getStatus()) ?>
                </span>
            </p>
        </div>
    </div>
    <div class="mt-3">
        <a href="<?= BASE_URL . '/veiculos/' . $veiculo->getId() . '/editar' ?>" class="btn btn-primary">
            <i class="bi bi-pencil-fill"></i> Editar
        </a>
        <a href="<?= BASE_URL . '/veiculos' ?>" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Voltar
        </a>
    </div>
</div>

<?php require_once __DIR__ . '/../templates/template-rodape.php' ?>
</body>
</html>