<?php /** @var \model\Funcionario $funcionario */ ?>
<!doctype html>
<html lang="pt-br">
<head>
    <?php require_once __DIR__ . '/../templates/template-head.php' ?>
    <title><?= htmlspecialchars($funcionario->getNome()) ?> - Locadora</title>
</head>
<body>
<?php require_once __DIR__ . '/../templates/template-menu.php' ?>

<div class="conteudo-principal container mt-3">
    <div class="card">
        <div class="card-body">
            <div class="d-flex align-items-center mb-3">
                <?php if (!empty($funcionario->getUrlFoto())) : ?>
                    <img src="<?= $funcionario->getUrlFoto() ?>"
                         class="rounded-circle border me-3"
                         style="width:80px;height:80px;object-fit:cover;" alt="Foto">
                <?php else : ?>
                    <div class="rounded-circle border d-flex align-items-center justify-content-center me-3"
                         style="width:80px;height:80px;">
                        <i class="bi bi-person-fill text-secondary" style="font-size:2rem;"></i>
                    </div>
                <?php endif; ?>
                <h2><?= htmlspecialchars($funcionario->getNome()) ?></h2>
            </div>
            <p><strong>ID:</strong> <?= $funcionario->getId() ?></p>
            <p><strong>CPF:</strong> <?= htmlspecialchars($funcionario->getCpf()) ?></p>
            <p><strong>Cargo:</strong> <?= htmlspecialchars($funcionario->getCargo()) ?></p>
            <p><strong>Telefone:</strong> <?= htmlspecialchars($funcionario->getTelefone()) ?></p>
        </div>
    </div>
    <div class="mt-3">
        <a href="<?= BASE_URL . '/funcionarios/' . $funcionario->getId() . '/editar' ?>" class="btn btn-primary">
            <i class="bi bi-pencil-fill"></i> Editar
        </a>
        <a href="<?= BASE_URL . '/funcionarios' ?>" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Voltar
        </a>
    </div>
</div>

<?php require_once __DIR__ . '/../templates/template-rodape.php' ?>
</body>
</html>