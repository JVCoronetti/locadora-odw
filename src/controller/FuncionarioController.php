<?php

namespace controller;

use dao\AluguelDAO;
use dao\FuncionarioDAO;
use Exception;
use model\Funcionario;
use utils\FileUpload;
use dao\PagamentoDAO;
use dao\VeiculoDAO;

class FuncionarioController
{
    public function novo()
    {
        $funcionario = new Funcionario();
        require __DIR__ . "/../view/funcionario/cadastro-funcionario.php";
    }

    public function cadastrar()
    {
        try {
            $id       = filter_input(INPUT_POST, 'id', FILTER_SANITIZE_NUMBER_INT);
            $nome     = filter_input(INPUT_POST, 'nome', FILTER_SANITIZE_SPECIAL_CHARS);
            $cpf      = filter_input(INPUT_POST, 'cpf', FILTER_SANITIZE_SPECIAL_CHARS);
            $cargo    = filter_input(INPUT_POST, 'cargo', FILTER_SANITIZE_SPECIAL_CHARS);
            $telefone = filter_input(INPUT_POST, 'telefone', FILTER_SANITIZE_SPECIAL_CHARS);

            $funcionario = $id ? FuncionarioDAO::buscarId($id) : new Funcionario();
            if (empty($funcionario))
                throw new Exception("Funcionário não encontrado.");

            $funcionario->setNome($nome);
            $funcionario->setCpf($cpf);
            $funcionario->setCargo($cargo);
            $funcionario->setTelefone($telefone);

            $fotoAntiga = null;
            $upload     = null;

            if (!empty($_FILES["foto_funcionario"]["tmp_name"])) {
                if (!empty($funcionario->getUrlFoto())) {
                    $fotoAntiga = $funcionario->getUrlFoto();
                }
                $upload = FileUpload::uploadImagem(
                    "funcionarios",
                    $_FILES["foto_funcionario"]["tmp_name"],
                    uniqid("funcionario_")
                );
                $funcionario->setUrlFoto($upload['secure_url']);
            }

            FuncionarioDAO::salvar($funcionario);

            if (!empty($fotoAntiga)) {
                FileUpload::deletarImagem("funcionarios", $fotoAntiga);
            }

            header('Location: ' . BASE_URL . '/funcionarios');
        } catch (Exception $ex) {
            if (!empty($upload['secure_url'])) {
                FileUpload::deletarImagem("funcionarios", $upload['secure_url']);
            }
            echo 'Falha ao salvar funcionário. ' . $ex->getMessage();
            header('Location: ' . BASE_URL . '/funcionarios/novo');
        } finally {
            exit;
        }
    }

    public function editar(array $params)
    {
        try {
            $id          = $params['id'];
            $funcionario = FuncionarioDAO::buscarId($id);
            if (empty($funcionario))
                throw new Exception("Funcionário não encontrado.");
        } catch (Exception $ex) {
            echo "Falha ao buscar funcionário. " . $ex->getMessage();
        } finally {
            require __DIR__ . "/../view/funcionario/cadastro-funcionario.php";
        }
    }

    public function listar()
    {
        try {
            $funcionarios = FuncionarioDAO::listar();
        } catch (Exception $ex) {
            echo "Falha ao listar os funcionários. " . $ex->getMessage();
        } finally {
            require __DIR__ . "/../view/funcionario/lista-funcionarios.php";
        }
    }

    public function buscar(array $params)
    {
        try {
            $id          = $params['id'];
            $funcionario = FuncionarioDAO::buscarId($id);
            if (empty($funcionario))
                throw new Exception("Funcionário não encontrado.");
        } catch (Exception $ex) {
            echo "Falha ao buscar funcionário. " . $ex->getMessage();
        } finally {
            require __DIR__ . "/../view/funcionario/visualizar-funcionario.php";
        }
    }

    public function remover(array $params)
{
    $isAjax = !empty($_SERVER['HTTP_X_REQUESTED_WITH'])
        && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';

    try {
        $id          = $params['id'];
        $funcionario = FuncionarioDAO::buscarId($id);
        if (empty($funcionario))
            throw new Exception("Funcionário não encontrado.");

        // Remove aluguéis e pagamentos vinculados
        $alugueis = AluguelDAO::buscarPorFuncionario($id);
        foreach ($alugueis as $aluguel) {
            $pagamentos = PagamentoDAO::buscarPorAluguel($aluguel->getId());
            foreach ($pagamentos as $pagamento) {
                PagamentoDAO::deletar($pagamento);
            }
            // Libera o veículo
            $veiculo = $aluguel->getVeiculo();
            $veiculo->setStatus('Disponivel');
            VeiculoDAO::salvar($veiculo);
            AluguelDAO::deletar($aluguel);
        }

        FuncionarioDAO::deletar($funcionario);

        if (!empty($funcionario->getUrlFoto())) {
            FileUpload::deletarImagem("funcionarios", $funcionario->getUrlFoto());
        }

        if ($isAjax) {
            header('Content-Type: application/json');
            echo json_encode(['sucesso' => true, 'mensagem' => 'Funcionário removido com sucesso.']);
            exit;
        }
    } catch (Exception $ex) {
        if ($isAjax) {
            header('Content-Type: application/json');
            http_response_code(400);
            echo json_encode(['sucesso' => false, 'mensagem' => $ex->getMessage()]);
            exit;
        }
        echo "Falha ao remover funcionário. " . $ex->getMessage();
    } finally {
        if (!$isAjax) {
            header('Location: ' . BASE_URL . '/funcionarios');
            exit;
        }
    }
}
}