<?php /** @var \model\Cliente $cliente */ ?>
<!doctype html>
<html lang="pt-br">
<head>
    <?php require_once __DIR__ . '/../templates/template-head.php' ?>
    <title><?= $cliente->getId() ? 'Editar' : 'Cadastrar' ?> Cliente - Locadora</title>
</head>
<body>
<?php require_once __DIR__ . '/../templates/template-menu.php' ?>

<div class="conteudo-principal container mt-3">
    <h1><i class="bi bi-person-plus-fill"></i> <?= $cliente->getId() ? 'Editar' : 'Cadastrar' ?> Cliente</h1>

    <form id="formCliente" action="<?= BASE_URL . '/clientes/cadastrar' ?>"
          method="POST" enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?= htmlspecialchars($cliente->getId() ?? '') ?>">

        <div class="mb-3">
            <label for="nome" class="form-label">Nome</label>
            <input id="nome" name="nome" type="text" class="form-control"
                   placeholder="Nome completo"
                   value="<?= htmlspecialchars($cliente->getNome() ?? '') ?>">
        </div>
        <div class="mb-3">
            <label for="cpf" class="form-label">CPF</label>
            <input id="cpf" name="cpf" type="text" class="form-control"
                   placeholder="000.000.000-00"
                   value="<?= htmlspecialchars($cliente->getCpf() ?? '') ?>">
        </div>
        <div class="mb-3">
            <label for="telefone" class="form-label">Telefone</label>
            <input id="telefone" name="telefone" type="text" class="form-control"
                   placeholder="(00) 00000-0000"
                   value="<?= htmlspecialchars($cliente->getTelefone() ?? '') ?>">
        </div>
        <div class="mb-3">
            <label for="foto_cliente" class="form-label">Foto</label>
            <?php if (!empty($cliente->getUrlFoto())) : ?>
                <div class="mb-2">
                    <img src="<?= $cliente->getUrlFoto() ?>"
                         class="rounded-circle border border-2 border-primary"
                         style="width:80px;height:80px;object-fit:cover;" alt="Foto atual">
                    <span class="ms-2 text-muted">Foto atual</span>
                </div>
            <?php endif; ?>
            <input id="foto_cliente" name="foto_cliente" type="file" class="form-control" accept="image/*">
        </div>

        <div class="d-flex justify-content-between">
            <button type="submit" class="btn btn-success"><i class="bi bi-check-lg"></i> Salvar</button>
            <a href="<?= BASE_URL . '/clientes' ?>" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Voltar</a>
        </div>
    </form>
</div>

<?php require_once __DIR__ . '/../templates/template-rodape.php' ?>
</body>
</html>