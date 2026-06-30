<?php /** @var \model\Cliente[] $clientes */ ?>
<!doctype html>
<html lang="pt-br">
<head>
    <?php require_once __DIR__ . '/../templates/template-head.php' ?>
    <title>Clientes - Locadora</title>
</head>
<body>
<?php require_once __DIR__ . '/../templates/template-menu.php' ?>

<div class="conteudo-principal container mt-3">
    <div id="alertContainer"></div>

    <div class="row align-items-center mb-3">
        <div class="col-9">
            <h1><i class="bi bi-people-fill"></i> Clientes</h1>
        </div>
        <div class="col-3 text-end">
            <a class="btn btn-primary" href="<?= BASE_URL . '/clientes/novo' ?>">
                <i class="bi bi-plus-lg"></i> Cadastrar
            </a>
        </div>
    </div>

    <table class="table table-striped table-hover">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Foto</th>
                <th>Nome</th>
                <th>CPF</th>
                <th>Telefone</th>
                <th>Opções</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($clientes as $cliente) : ?>
            <tr id="linha-cliente-<?= $cliente->getId() ?>">
                <td><?= $cliente->getId() ?></td>
                <td>
                    <?php if (!empty($cliente->getUrlFoto())) : ?>
                        <img src="<?= $cliente->getUrlFoto() ?>"
                             class="img-foto-tabela rounded-circle border border-2 border-primary"
                             alt="Foto de <?= htmlspecialchars($cliente->getNome()) ?>">
                    <?php else : ?>
                        <div class="border border-2 border-primary rounded-circle img-foto-tabela d-flex align-items-center justify-content-center">
                            <i class="bi bi-person-fill text-primary"></i>
                        </div>
                    <?php endif; ?>
                </td>
                <td><?= htmlspecialchars($cliente->getNome()) ?></td>
                <td><?= htmlspecialchars($cliente->getCpf()) ?></td>
                <td><?= htmlspecialchars($cliente->getTelefone()) ?></td>
                <td>
                    <a class="btn btn-sm btn-outline-primary"
                       href="<?= BASE_URL . '/clientes/' . $cliente->getId() . '/editar' ?>">
                        <i class="bi bi-pencil-fill"></i>
                    </a>
                    <a class="btn btn-sm btn-outline-secondary"
                       href="<?= BASE_URL . '/clientes/' . $cliente->getId() ?>">
                        <i class="bi bi-eye-fill"></i>
                    </a>
                    <button class="btn btn-sm btn-outline-danger" type="button"
                            data-bs-toggle="modal" data-bs-target="#modalRemover<?= $cliente->getId() ?>">
                        <i class="bi bi-trash2-fill"></i>
                    </button>
                </td>
            </tr>
            <div class="modal fade" id="modalRemover<?= $cliente->getId() ?>" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title"><i class="bi bi-exclamation-triangle-fill text-danger"></i> Confirmar remoção</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            Tem certeza que deseja remover o cliente
                            <strong><?= htmlspecialchars($cliente->getNome()) ?></strong>?
                            Esta ação não pode ser desfeita.
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                            <form class="form-remover-ajax"
                                  action="<?= BASE_URL . '/clientes/' . $cliente->getId() . '/remover' ?>"
                                  method="POST"
                                  data-id="<?= $cliente->getId() ?>"
                                  data-tipo="cliente">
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