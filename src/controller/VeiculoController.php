<?php

namespace controller;

use dao\AluguelDAO;
use dao\VeiculoDAO;
use Exception;
use model\Veiculo;
use utils\FileUpload;
use dao\PagamentoDAO;

class VeiculoController
{
    public function novo()
    {
        $veiculo = new Veiculo();
        require __DIR__ . "/../view/veiculo/cadastro-veiculo.php";
    }

    public function cadastrar()
    {
        try {
            $id     = filter_input(INPUT_POST, 'id', FILTER_SANITIZE_NUMBER_INT);
            $modelo = filter_input(INPUT_POST, 'modelo', FILTER_SANITIZE_SPECIAL_CHARS);
            $marca  = filter_input(INPUT_POST, 'marca', FILTER_SANITIZE_SPECIAL_CHARS);
            $ano    = filter_input(INPUT_POST, 'ano', FILTER_SANITIZE_NUMBER_INT);
            $placa  = filter_input(INPUT_POST, 'placa', FILTER_SANITIZE_SPECIAL_CHARS);
            $status = filter_input(INPUT_POST, 'status', FILTER_SANITIZE_SPECIAL_CHARS);

            $veiculo = $id ? VeiculoDAO::buscarId($id) : new Veiculo();
            if (empty($veiculo))
                throw new Exception("Veículo não encontrado.");

            $veiculo->setModelo($modelo);
            $veiculo->setMarca($marca);
            $veiculo->setAno($ano);
            $veiculo->setPlaca($placa);
            $veiculo->setStatus($status);

            $fotoAntiga = null;
            $upload     = null;

            if (!empty($_FILES["foto_veiculo"]["tmp_name"])) {
                if (!empty($veiculo->getUrlFoto())) {
                    $fotoAntiga = $veiculo->getUrlFoto();
                }
                $upload = FileUpload::uploadImagem(
                    "veiculos",
                    $_FILES["foto_veiculo"]["tmp_name"],
                    uniqid("veiculo_")
                );
                $veiculo->setUrlFoto($upload['secure_url']);
            }

            VeiculoDAO::salvar($veiculo);

            if (!empty($fotoAntiga)) {
                FileUpload::deletarImagem("veiculos", $fotoAntiga);
            }

            header('Location: ' . BASE_URL . '/veiculos');
        } catch (Exception $ex) {
            if (!empty($upload['secure_url'])) {
                FileUpload::deletarImagem("veiculos", $upload['secure_url']);
            }
            echo 'Falha ao salvar veículo. ' . $ex->getMessage();
            header('Location: ' . BASE_URL . '/veiculos/novo');
        } finally {
            exit;
        }
    }

    public function editar(array $params)
    {
        try {
            $id      = $params['id'];
            $veiculo = VeiculoDAO::buscarId($id);
            if (empty($veiculo))
                throw new Exception("Veículo não encontrado.");
        } catch (Exception $ex) {
            echo "Falha ao buscar veículo. " . $ex->getMessage();
        } finally {
            require __DIR__ . "/../view/veiculo/cadastro-veiculo.php";
        }
    }

    public function listar()
    {
        try {
            $veiculos = VeiculoDAO::listar();
        } catch (Exception $ex) {
            echo "Falha ao listar os veículos. " . $ex->getMessage();
        } finally {
            require __DIR__ . "/../view/veiculo/lista-veiculos.php";
        }
    }

    public function buscar(array $params)
    {
        try {
            $id      = $params['id'];
            $veiculo = VeiculoDAO::buscarId($id);
            if (empty($veiculo))
                throw new Exception("Veículo não encontrado.");
        } catch (Exception $ex) {
            echo "Falha ao buscar veículo. " . $ex->getMessage();
        } finally {
            require __DIR__ . "/../view/veiculo/visualizar-veiculo.php";
        }
    }

    public function remover(array $params)
    {
        $isAjax = !empty($_SERVER['HTTP_X_REQUESTED_WITH'])
            && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';

        try {
            $id      = $params['id'];
            $veiculo = VeiculoDAO::buscarId($id);
            if (empty($veiculo))
                throw new Exception("Veículo não encontrado.");

            // Remove aluguéis e pagamentos vinculados
            $alugueis = AluguelDAO::buscarPorVeiculo($id);
            foreach ($alugueis as $aluguel) {
                $pagamentos = PagamentoDAO::buscarPorAluguel($aluguel->getId());
                foreach ($pagamentos as $pagamento) {
                    PagamentoDAO::deletar($pagamento);
                }
                AluguelDAO::deletar($aluguel);
            }

            VeiculoDAO::deletar($veiculo);

            if (!empty($veiculo->getUrlFoto())) {
                FileUpload::deletarImagem("veiculos", $veiculo->getUrlFoto());
            }

            if ($isAjax) {
                header('Content-Type: application/json');
                echo json_encode(['sucesso' => true, 'mensagem' => 'Veículo removido com sucesso.']);
                exit;
            }
        } catch (Exception $ex) {
            if ($isAjax) {
                header('Content-Type: application/json');
                http_response_code(400);
                echo json_encode(['sucesso' => false, 'mensagem' => $ex->getMessage()]);
                exit;
            }
            echo "Falha ao remover veículo. " . $ex->getMessage();
        } finally {
            if (!$isAjax) {
                header('Location: ' . BASE_URL . '/veiculos');
                exit;
            }
        }
    }
}