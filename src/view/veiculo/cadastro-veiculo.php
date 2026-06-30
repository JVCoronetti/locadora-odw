<?php /** @var \model\Veiculo $veiculo */ ?>
<!doctype html>
<html lang="pt-br">
<head>
    <?php require_once __DIR__ . '/../templates/template-head.php' ?>
    <title><?= $veiculo->getId() ? 'Editar' : 'Cadastrar' ?> Veículo - Locadora</title>
</head>
<body>
<?php require_once __DIR__ . '/../templates/template-menu.php' ?>

<div class="conteudo-principal container mt-3">
    <h1><i class="bi bi-car-front-fill"></i> <?= $veiculo->getId() ? 'Editar' : 'Cadastrar' ?> Veículo</h1>

    <form id="formVeiculo" action="<?= BASE_URL . '/veiculos/cadastrar' ?>"
          method="POST" enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?= htmlspecialchars($veiculo->getId() ?? '') ?>">

        <div class="mb-3">
            <label for="modelo" class="form-label">Modelo</label>
            <input id="modelo" name="modelo" type="text" class="form-control"
                   placeholder="Ex: Civic" value="<?= htmlspecialchars($veiculo->getModelo() ?? '') ?>">
        </div>
        <div class="mb-3">
            <label for="marca" class="form-label">Marca</label>
            <input id="marca" name="marca" type="text" class="form-control"
                   placeholder="Ex: Honda" value="<?= htmlspecialchars($veiculo->getMarca() ?? '') ?>">
        </div>
        <div class="mb-3">
            <label for="ano" class="form-label">Ano</label>
            <input id="ano" name="ano" type="number" class="form-control"
                   placeholder="Ex: 2022" value="<?= htmlspecialchars($veiculo->getAno() ?? '') ?>">
        </div>
        <div class="mb-3">
            <label for="placa" class="form-label">Placa</label>
            <input id="placa" name="placa" type="text" class="form-control"
                   placeholder="AAA-0000" value="<?= htmlspecialchars($veiculo->getPlaca() ?? '') ?>">
        </div>
        <div class="mb-3">
            <label for="status" class="form-label">Status</label>
            <select id="status" name="status" class="form-control">
                <option value="Disponivel" <?= $veiculo->getStatus() == 'Disponivel' ? 'selected' : '' ?>>Disponível</option>
                <option value="Alugado" <?= $veiculo->getStatus() == 'Alugado' ? 'selected' : '' ?>>Alugado</option>
            </select>
        </div>
        <div class="mb-3">
            <label for="foto_veiculo" class="form-label">Foto</label>
            <?php if (!empty($veiculo->getUrlFoto())) : ?>
                <div class="mb-2">
                    <img src="<?= $veiculo->getUrlFoto() ?>"
                         class="rounded border"
                         style="width:80px;height:80px;object-fit:cover;" alt="Foto atual">
                    <span class="ms-2 text-muted">Foto atual</span>
                </div>
            <?php endif; ?>
            <input id="foto_veiculo" name="foto_veiculo" type="file" class="form-control" accept="image/*">
        </div>

        <div class="d-flex justify-content-between">
            <button type="submit" class="btn btn-success"><i class="bi bi-check-lg"></i> Salvar</button>
            <a href="<?= BASE_URL . '/veiculos' ?>" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Voltar</a>
        </div>
    </form>
</div>

<?php require_once __DIR__ . '/../templates/template-rodape.php' ?>
</body>
</html>