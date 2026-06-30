<?php

namespace controller;

use dao\AluguelDAO;
use dao\ClienteDAO;
use dao\FuncionarioDAO;
use dao\PagamentoDAO;
use dao\VeiculoDAO;
use Exception;
use model\Aluguel;

class AluguelController
{
    public function novo()
    {
        $aluguel      = new Aluguel();
        $clientes     = ClienteDAO::listar();
        $veiculos     = VeiculoDAO::buscarDisponiveis();
        $funcionarios = FuncionarioDAO::listar();
        require __DIR__ . "/../view/aluguel/cadastro-aluguel.php";
    }

    public function cadastrar()
    {
        try {
            $id            = filter_input(INPUT_POST, 'id', FILTER_SANITIZE_NUMBER_INT);
            $idCliente     = filter_input(INPUT_POST, 'id_cliente', FILTER_SANITIZE_NUMBER_INT);
            $idVeiculo     = filter_input(INPUT_POST, 'id_veiculo', FILTER_SANITIZE_NUMBER_INT);
            $idFuncionario = filter_input(INPUT_POST, 'id_funcionario', FILTER_SANITIZE_NUMBER_INT);
            $dataInicio    = filter_input(INPUT_POST, 'data_inicio', FILTER_SANITIZE_SPECIAL_CHARS);
            $dataFim       = filter_input(INPUT_POST, 'data_fim', FILTER_SANITIZE_SPECIAL_CHARS);

            $cliente     = ClienteDAO::buscarId($idCliente);
            $veiculo     = VeiculoDAO::buscarId($idVeiculo);
            $funcionario = FuncionarioDAO::buscarId($idFuncionario);

            if (empty($cliente) || empty($veiculo) || empty($funcionario))
                throw new Exception("Cliente, veículo ou funcionário não encontrado.");

            $aluguel = $id ? AluguelDAO::buscarId($id) : new Aluguel();
            if (empty($aluguel))
                throw new Exception("Aluguel não encontrado.");

            $aluguel->setCliente($cliente);
            $aluguel->setVeiculo($veiculo);
            $aluguel->setFuncionario($funcionario);
            $aluguel->setDataInicio(new \DateTime($dataInicio));
            $aluguel->setDataFim(new \DateTime($dataFim));

            $veiculo->setStatus('Alugado');
            VeiculoDAO::salvar($veiculo);

            AluguelDAO::salvar($aluguel);
            header('Location: ' . BASE_URL . '/alugueis');
        } catch (Exception $ex) {
            echo 'Falha ao salvar aluguel. ' . $ex->getMessage();
            header('Location: ' . BASE_URL . '/alugueis/novo');
        } finally {
            exit;
        }
    }

    public function listar()
    {
        try {
            $alugueis = AluguelDAO::listar();
        } catch (Exception $ex) {
            echo "Falha ao listar os aluguéis. " . $ex->getMessage();
        } finally {
            require __DIR__ . "/../view/aluguel/lista-alugueis.php";
        }
    }

    public function buscar(array $params)
    {
        try {
            $id      = $params['id'];
            $aluguel = AluguelDAO::buscarId($id);
            if (empty($aluguel))
                throw new Exception("Aluguel não encontrado.");
        } catch (Exception $ex) {
            echo "Falha ao buscar aluguel. " . $ex->getMessage();
        } finally {
            require __DIR__ . "/../view/aluguel/visualizar-aluguel.php";
        }
    }

    public function remover(array $params)
    {
        $isAjax = !empty($_SERVER['HTTP_X_REQUESTED_WITH'])
            && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';

        try {
            $id      = $params['id'];
            $aluguel = AluguelDAO::buscarId($id);
            if (empty($aluguel))
                throw new Exception("Aluguel não encontrado.");

            // Verifica se o aluguel tem pagamentos vinculados
            $pagamentos = PagamentoDAO::buscarPorAluguel($id);

            // Só pode remover se NÃO tiver pagamento (aluguel em aberto)
            // OU se já tiver pagamento (aluguel finalizado)
            // Em ambos os casos permite remover, mas avisa o status
            // Deleta os pagamentos vinculados primeiro para não violar integridade
            foreach ($pagamentos as $pagamento) {
                PagamentoDAO::deletar($pagamento);
            }

            // Libera o veículo
            $veiculo = $aluguel->getVeiculo();
            $veiculo->setStatus('Disponivel');
            VeiculoDAO::salvar($veiculo);

            AluguelDAO::deletar($aluguel);

            if ($isAjax) {
                header('Content-Type: application/json');
                echo json_encode(['sucesso' => true, 'mensagem' => 'Aluguel removido com sucesso. Veículo liberado.']);
                exit;
            }
        } catch (Exception $ex) {
            if ($isAjax) {
                header('Content-Type: application/json');
                http_response_code(400);
                echo json_encode(['sucesso' => false, 'mensagem' => $ex->getMessage()]);
                exit;
            }
            echo "Falha ao remover aluguel. " . $ex->getMessage();
        } finally {
            if (!$isAjax) {
                header('Location: ' . BASE_URL . '/alugueis');
                exit;
            }
        }
    }
}