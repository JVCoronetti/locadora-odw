<?php /** @var \model\Funcionario $funcionario */ ?>
<!doctype html>
<html lang="pt-br">
<head>
    <?php require_once __DIR__ . '/../templates/template-head.php' ?>
    <title><?= $funcionario->getId() ? 'Editar' : 'Cadastrar' ?> Funcionário</title>
</head>
<body>
<?php require_once __DIR__ . '/../templates/template-menu.php' ?>

<div class="conteudo-principal container mt-3">
    <h1><i class="bi bi-person-plus-fill"></i> <?= $funcionario->getId() ? 'Editar' : 'Cadastrar' ?> Funcionário</h1>

    <form id="formFuncionario" action="<?= BASE_URL . '/funcionarios/cadastrar' ?>"
          method="POST" enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?= htmlspecialchars($funcionario->getId() ?? '') ?>">

        <div class="mb-3">
            <label for="nome" class="form-label">Nome</label>
            <input id="nome" name="nome" type="text" class="form-control"
                   value="<?= htmlspecialchars($funcionario->getNome() ?? '') ?>">
        </div>
        <div class="mb-3">
            <label for="cpf" class="form-label">CPF</label>
            <input id="cpf" name="cpf" type="text" class="form-control"
                   placeholder="000.000.000-00"
                   value="<?= htmlspecialchars($funcionario->getCpf() ?? '') ?>">
        </div>
        <div class="mb-3">
            <label for="cargo" class="form-label">Cargo</label>
            <input id="cargo" name="cargo" type="text" class="form-control"
                   value="<?= htmlspecialchars($funcionario->getCargo() ?? '') ?>">
        </div>
        <div class="mb-3">
            <label for="telefone" class="form-label">Telefone</label>
            <input id="telefone" name="telefone" type="text" class="form-control"
                   placeholder="(00) 00000-0000"
                   value="<?= htmlspecialchars($funcionario->getTelefone() ?? '') ?>">
        </div>
        <div class="mb-3">
            <label for="foto_funcionario" class="form-label">Foto</label>
            <?php if (!empty($funcionario->getUrlFoto())) : ?>
                <div class="mb-2">
                    <img src="<?= $funcionario->getUrlFoto() ?>"
                         class="rounded-circle border"
                         style="width:80px;height:80px;object-fit:cover;" alt="Foto atual">
                </div>
            <?php endif; ?>
            <input id="foto_funcionario" name="foto_funcionario" type="file" class="form-control" accept="image/*">
        </div>

        <div class="d-flex justify-content-between">
            <button type="submit" class="btn btn-success"><i class="bi bi-check-lg"></i> Salvar</button>
            <a href="<?= BASE_URL . '/funcionarios' ?>" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Voltar</a>
        </div>
    </form>
</div>

<?php require_once __DIR__ . '/../templates/template-rodape.php' ?>
</body>
</html>