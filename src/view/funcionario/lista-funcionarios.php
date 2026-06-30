<?php /** @var \model\Funcionario[] $funcionarios */ ?>
<!doctype html>
<html lang="pt-br">
<head>
    <?php require_once __DIR__ . '/../templates/template-head.php' ?>
    <title>Funcionários - Locadora</title>
</head>
<body>
<?php require_once __DIR__ . '/../templates/template-menu.php' ?>

<div class="conteudo-principal container mt-3">
    <div id="alertContainer"></div>

    <div class="row align-items-center mb-3">
        <div class="col-9">
            <h1><i class="bi bi-person-badge-fill"></i> Funcionários</h1>
        </div>
        <div class="col-3 text-end">
            <a class="btn btn-primary" href="<?= BASE_URL . '/funcionarios/novo' ?>">
                <i class="bi bi-plus-lg"></i> Cadastrar
            </a>
        </div>
    </div>

    <table class="table table-striped table-hover">
        <thead class="table-dark">
            <tr><th>#</th><th>Foto</th><th>Nome</th><th>CPF</th><th>Cargo</th><th>Telefone</th><th>Opções</th></tr>
        </thead>
        <tbody>
        <?php foreach ($funcionarios as $funcionario) : ?>
            <tr id="linha-funcionario-<?= $funcionario->getId() ?>">
                <td><?= $funcionario->getId() ?></td>
                <td>
                    <?php if (!empty($funcionario->getUrlFoto())) : ?>
                        <img src="<?= $funcionario->getUrlFoto() ?>"
                             class="img-foto-tabela rounded-circle border border-2"
                             alt="Foto de <?= htmlspecialchars($funcionario->getNome()) ?>">
                    <?php else : ?>
                        <div class="border rounded-circle img-foto-tabela d-flex align-items-center justify-content-center">
                            <i class="bi bi-person-fill text-secondary"></i>
                        </div>
                    <?php endif; ?>
                </td>
                <td><?= htmlspecialchars($funcionario->getNome()) ?></td>
                <td><?= htmlspecialchars($funcionario->getCpf()) ?></td>
                <td><?= htmlspecialchars($funcionario->getCargo()) ?></td>
                <td><?= htmlspecialchars($funcionario->getTelefone()) ?></td>
                <td>
                    <a class="btn btn-sm btn-outline-primary"
                       href="<?= BASE_URL . '/funcionarios/' . $funcionario->getId() . '/editar' ?>">
                        <i class="bi bi-pencil-fill"></i>
                    </a>
                    <a class="btn btn-sm btn-outline-secondary"
                       href="<?= BASE_URL . '/funcionarios/' . $funcionario->getId() ?>">
                        <i class="bi bi-eye-fill"></i>
                    </a>
                    <button class="btn btn-sm btn-outline-danger" type="button"
                            data-bs-toggle="modal" data-bs-target="#modalRemover<?= $funcionario->getId() ?>">
                        <i class="bi bi-trash2-fill"></i>
                    </button>
                </td>
            </tr>
            <div class="modal fade" id="modalRemover<?= $funcionario->getId() ?>" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title"><i class="bi bi-exclamation-triangle-fill text-danger"></i> Confirmar remoção</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            Tem certeza que deseja remover o funcionário
                            <strong><?= htmlspecialchars($funcionario->getNome()) ?></strong>?
                            Esta ação não pode ser desfeita.
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                            <form class="form-remover-ajax"
                                  action="<?= BASE_URL . '/funcionarios/' . $funcionario->getId() . '/remover' ?>"
                                  method="POST"
                                  data-id="<?= $funcionario->getId() ?>"
                                  data-tipo="funcionario">
                                <button type="submit" class="btn btn-danger">
                                    <i class="bi bi-trash2-fill"></i> Remover
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require_once __DIR__ . '/../templates/template-rodape.php' ?>
</body>
</html>