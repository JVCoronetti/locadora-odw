<?php /** @var \model\Aluguel[] $alugueis */ ?>
<!doctype html>
<html lang="pt-br">
<head>
    <?php require_once __DIR__ . '/../templates/template-head.php' ?>
    <title>Aluguéis - Locadora</title>
</head>
<body>
<?php require_once __DIR__ . '/../templates/template-menu.php' ?>

<div class="conteudo-principal container mt-3">
    <div id="alertContainer"></div>

    <div class="row align-items-center mb-3">
        <div class="col-9">
            <h1><i class="bi bi-clipboard-check-fill"></i> Aluguéis</h1>
        </div>
        <div class="col-3 text-end">
            <a class="btn btn-primary" href="<?= BASE_URL . '/alugueis/novo' ?>">
                <i class="bi bi-plus-lg"></i> Registrar
            </a>
        </div>
    </div>

    <table class="table table-striped table-hover">
        <thead class="table-dark">
            <tr><th>#</th><th>Cliente</th><th>Veículo</th><th>Funcionário</th><th>Início</th><th>Fim</th><th>Opções</th></tr>
        </thead>
        <tbody>
        <?php foreach ($alugueis as $aluguel) : ?>
            <tr id="linha-aluguel-<?= $aluguel->getId() ?>">
                <td><?= $aluguel->getId() ?></td>
                <td><?= htmlspecialchars($aluguel->getCliente()->getNome()) ?></td>
                <td><?= htmlspecialchars($aluguel->getVeiculo()->getMarca() . ' ' . $aluguel->getVeiculo()->getModelo()) ?></td>
                <td><?= htmlspecialchars($aluguel->getFuncionario()->getNome()) ?></td>
                <td><?= $aluguel->getDataInicio()->format('d/m/Y') ?></td>
                <td><?= $aluguel->getDataFim()->format('d/m/Y') ?></td>
                <td>
                    <a class="btn btn-sm btn-outline-secondary"
                       href="<?= BASE_URL . '/alugueis/' . $aluguel->getId() ?>">
                        <i class="bi bi-eye-fill"></i>
                    </a>
                    <button class="btn btn-sm btn-outline-danger" type="button"
                            data-bs-toggle="modal" data-bs-target="#modalRemover<?= $aluguel->getId() ?>">
                        <i class="bi bi-trash2-fill"></i>
                    </button>
                </td>
            </tr>
            <div class="modal fade" id="modalRemover<?= $aluguel->getId() ?>" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title"><i class="bi bi-exclamation-triangle-fill text-danger"></i> Confirmar remoção</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            Tem certeza que deseja remover o aluguel #<?= $aluguel->getId() ?>
                            de <strong><?= htmlspecialchars($aluguel->getCliente()->getNome()) ?></strong>?
                            O veículo voltará a ficar disponível. Esta ação não pode ser desfeita.
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                            <form class="form-remover-ajax"
                                  action="<?= BASE_URL . '/alugueis/' . $aluguel->getId() . '/remover' ?>"
                                  method="POST"
                                  data-id="<?= $aluguel->getId() ?>"
                                  data-tipo="aluguel">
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