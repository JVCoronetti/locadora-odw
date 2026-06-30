<?php /** @var \model\Pagamento[] $pagamentos */ ?>
<!doctype html>
<html lang="pt-br">
<head>
    <?php require_once __DIR__ . '/../templates/template-head.php' ?>
    <title>Pagamentos - Locadora</title>
</head>
<body>
<?php require_once __DIR__ . '/../templates/template-menu.php' ?>

<div class="conteudo-principal container mt-3">
    <div id="alertContainer"></div>

    <div class="row align-items-center mb-3">
        <div class="col-9">
            <h1><i class="bi bi-cash-coin"></i> Pagamentos</h1>
        </div>
        <div class="col-3 text-end">
            <a class="btn btn-primary" href="<?= BASE_URL . '/pagamentos/novo' ?>">
                <i class="bi bi-plus-lg"></i> Registrar
            </a>
        </div>
    </div>

    <table class="table table-striped table-hover">
        <thead class="table-dark">
            <tr><th>#</th><th>Aluguel</th><th>Cliente</th><th>Valor</th><th>Data</th><th>Forma</th><th>Opções</th></tr>
        </thead>
        <tbody>
        <?php foreach ($pagamentos as $pagamento) : ?>
            <tr id="linha-pagamento-<?= $pagamento->getId() ?>">
                <td><?= $pagamento->getId() ?></td>
                <td>#<?= $pagamento->getAluguel()->getId() ?></td>
                <td><?= htmlspecialchars($pagamento->getAluguel()->getCliente()->getNome()) ?></td>
                <td>R$ <?= number_format($pagamento->getValor(), 2, ',', '.') ?></td>
                <td><?= $pagamento->getDataPagamento()->format('d/m/Y') ?></td>
                <td><?= htmlspecialchars($pagamento->getFormaPagamento()) ?></td>
                <td>
                    <a class="btn btn-sm btn-outline-secondary"
                       href="<?= BASE_URL . '/pagamentos/' . $pagamento->getId() ?>">
                        <i class="bi bi-eye-fill"></i>
                    </a>
                    <button class="btn btn-sm btn-outline-danger" type="button"
                            data-bs-toggle="modal" data-bs-target="#modalRemover<?= $pagamento->getId() ?>">
                        <i class="bi bi-trash2-fill"></i>
                    </button>
                </td>
            </tr>
            <div class="modal fade" id="modalRemover<?= $pagamento->getId() ?>" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title"><i class="bi bi-exclamation-triangle-fill text-danger"></i> Confirmar remoção</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            Tem certeza que deseja remover o pagamento #<?= $pagamento->getId() ?>
                            de <strong>R$ <?= number_format($pagamento->getValor(), 2, ',', '.') ?></strong>?
                            Esta ação não pode ser desfeita.
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                            <form class="form-remover-ajax"
                                  action="<?= BASE_URL . '/pagamentos/' . $pagamento->getId() . '/remover' ?>"
                                  method="POST"
                                  data-id="<?= $pagamento->getId() ?>"
                                  data-tipo="pagamento">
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