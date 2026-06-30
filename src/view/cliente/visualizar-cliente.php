<?php /** @var \model\Cliente $cliente */ ?>
<!doctype html>
<html lang="pt-br">
<head>
    <?php require_once __DIR__ . '/../templates/template-head.php' ?>
    <title><?= htmlspecialchars($cliente->getNome()) ?> - Locadora</title>
</head>
<body>
<?php require_once __DIR__ . '/../templates/template-menu.php' ?>

<div class="conteudo-principal container mt-3">
    <div class="card">
        <div class="card-body">
            <div class="d-flex align-items-center mb-3">
                <?php if (!empty($cliente->getUrlFoto())) : ?>
                    <img src="<?= $cliente->getUrlFoto() ?>"
                         class="rounded-circle border border-2 border-primary me-3"
                         style="width:80px;height:80px;object-fit:cover;"
                         alt="Foto de <?= htmlspecialchars($cliente->getNome()) ?>">
                <?php else : ?>
                    <div class="rounded-circle border border-2 border-primary d-flex align-items-center justify-content-center me-3"
                         style="width:80px;height:80px;">
                        <i class="bi bi-person-fill text-primary" style="font-size:2rem;"></i>
                    </div>
                <?php endif; ?>
                <h2 class="mb-0"><?= htmlspecialchars($cliente->getNome()) ?></h2>
            </div>
            <p><strong>ID:</strong> <?= $cliente->getId() ?></p>
            <p><strong>CPF:</strong> <?= htmlspecialchars($cliente->getCpf()) ?></p>
            <p><strong>Telefone:</strong> <?= htmlspecialchars($cliente->getTelefone()) ?></p>
        </div>
    </div>
    <div class="mt-3">
        <a href="<?= BASE_URL . '/clientes/' . $cliente->getId() . '/editar' ?>" class="btn btn-primary">
            <i class="bi bi-pencil-fill"></i> Editar
        </a>
        <a href="<?= BASE_URL . '/clientes' ?>" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Voltar
        </a>
    </div>
</div>

<?php require_once __DIR__ . '/../templates/template-rodape.php' ?>
</body>
</html>