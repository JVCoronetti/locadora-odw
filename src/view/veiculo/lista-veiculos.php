<?php /** @var \model\Veiculo[] $veiculos */ ?>
<!doctype html>
<html lang="pt-br">
<head>
    <?php require_once __DIR__ . '/../templates/template-head.php' ?>
    <title>Veículos - Locadora</title>
</head>
<body>
<?php require_once __DIR__ . '/../templates/template-menu.php' ?>

<div class="conteudo-principal container mt-3">
    <div id="alertContainer"></div>

    <div class="row align-items-center mb-3">
        <div class="col-9">
            <h1><i class="bi bi-car-front"></i> Veículos</h1>
        </div>
        <div class="col-3 text-end">
            <a class="btn btn-primary" href="<?= BASE_URL . '/veiculos/novo' ?>">
                <i class="bi bi-plus-lg"></i> Cadastrar
            </a>
        </div>
    </div>

    <table class="table table-striped table-hover">
        <thead class="table-dark">
            <tr>
                <th>#</th><th>Foto</th><th>Modelo</th><th>Marca</th><th>Ano</th><th>Placa</th><th>Status</th><th>Opções</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($veiculos as $veiculo) : ?>
            <tr id="linha-veiculo-<?= $veiculo->getId() ?>">
                <td><?= $veiculo->getId() ?></td>
                <td>
                    <?php if (!empty($veiculo->getUrlFoto())) : ?>
                        <img src="<?= $veiculo->getUrlFoto() ?>"
                             class="img-foto-tabela rounded border" alt="Foto do veículo">
                    <?php else : ?>
                        <div class="border rounded img-foto-tabela d-flex align-items-center justify-content-center">
                            <i class="bi bi-car-front text-secondary"></i>
                        </div>
                    <?php endif; ?>
                </td>
                <td><?= htmlspecialchars($veiculo->getModelo()) ?></td>
                <td><?= htmlspecialchars($veiculo->getMarca()) ?></td>
                <td><?= htmlspecialchars($veiculo->getAno()) ?></td>
                <td><?= htmlspecialchars($veiculo->getPlaca()) ?></td>
                <td>
                    <span class="badge <?= $veiculo->getStatus() == 'Disponivel' ? 'bg-success' : 'bg-danger' ?>">
                        <?= htmlspecialchars($veiculo->getStatus()) ?>
                    </span>
                </td>
                <td>
                    <a class="btn btn-sm btn-outline-primary"
                       href="<?= BASE_URL . '/veiculos/' . $veiculo->getId() . '/editar' ?>">
                        <i class="bi bi-pencil-fill"></i>
                    </a>
                    <a class="btn btn-sm btn-outline-secondary"
                       href="<?= BASE_URL . '/veiculos/' . $veiculo->getId() ?>">
                        <i class="bi bi-eye-fill"></i>
                    </a>
                    <button class="btn btn-sm btn-outline-danger" type="button"
                            data-bs-toggle="modal" data-bs-target="#modalRemover<?= $veiculo->getId() ?>">
                        <i class="bi bi-trash2-fill"></i>
                    </button>
                </td>
            </tr>
            <div class="modal fade" id="modalRemover<?= $veiculo->getId() ?>" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title"><i class="bi bi-exclamation-triangle-fill text-danger"></i> Confirmar remoção</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            Tem certeza que deseja remover o veículo
                            <strong><?= htmlspecialchars($veiculo->getMarca() . ' ' . $veiculo->getModelo()) ?></strong>
                            (placa <?= htmlspecialchars($veiculo->getPlaca()) ?>)?
                            Esta ação não pode ser desfeita.
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                            <form class="form-remover-ajax"
                                  action="<?= BASE_URL . '/veiculos/' . $veiculo->getId() . '/remover' ?>"
                                  method="POST"
                                  data-id="<?= $veiculo->getId() ?>"
                                  data-tipo="veiculo">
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