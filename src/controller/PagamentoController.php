<?php

namespace controller;

use dao\AluguelDAO;
use dao\PagamentoDAO;
use dao\VeiculoDAO;
use Exception;
use model\Pagamento;

class PagamentoController
{
    public function novo()
    {
        $pagamento = new Pagamento();
        $alugueis  = AluguelDAO::listar();
        require __DIR__ . "/../view/pagamento/cadastro-pagamento.php";
    }

    public function cadastrar()
    {
        try {
            $id             = filter_input(INPUT_POST, 'id', FILTER_SANITIZE_NUMBER_INT);
            $idAluguel      = filter_input(INPUT_POST, 'id_aluguel', FILTER_SANITIZE_NUMBER_INT);
            $valor          = filter_input(INPUT_POST, 'valor', FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
            $dataPagamento  = filter_input(INPUT_POST, 'data_pagamento', FILTER_SANITIZE_SPECIAL_CHARS);
            $formaPagamento = filter_input(INPUT_POST, 'forma_pagamento', FILTER_SANITIZE_SPECIAL_CHARS);

            $aluguel = AluguelDAO::buscarId($idAluguel);
            if (empty($aluguel))
                throw new Exception("Aluguel não encontrado.");

            // Impede mais de um pagamento para o mesmo aluguel
            if (!$id && PagamentoDAO::buscarPorAluguel($idAluguel))
                throw new Exception("Este aluguel já possui um pagamento cadastrado.");

            $pagamento = $id ? PagamentoDAO::buscarId($id) : new Pagamento();
            if (empty($pagamento))
                throw new Exception("Pagamento não encontrado.");

            $pagamento->setAluguel($aluguel);
            $pagamento->setValor($valor);
            $pagamento->setDataPagamento(new \DateTime($dataPagamento));
            $pagamento->setFormaPagamento($formaPagamento);

            PagamentoDAO::salvar($pagamento);

            // Libera o veículo após o pagamento
            $veiculo = $aluguel->getVeiculo();
            $veiculo->setStatus('Disponivel');
            VeiculoDAO::salvar($veiculo);

            header('Location: ' . BASE_URL . '/pagamentos');
        } catch (Exception $ex) {
            echo 'Falha ao salvar pagamento. ' . $ex->getMessage();
            header('Location: ' . BASE_URL . '/pagamentos/novo');
        } finally {
            exit;
        }
    }

    public function listar()
    {
        try {
            $pagamentos = PagamentoDAO::listar();
        } catch (Exception $ex) {
            echo "Falha ao listar os pagamentos. " . $ex->getMessage();
        } finally {
            require __DIR__ . "/../view/pagamento/lista-pagamentos.php";
        }
    }

    public function buscar(array $params)
    {
        try {
            $id        = $params['id'];
            $pagamento = PagamentoDAO::buscarId($id);
            if (empty($pagamento))
                throw new Exception("Pagamento não encontrado.");
        } catch (Exception $ex) {
            echo "Falha ao buscar pagamento. " . $ex->getMessage();
        } finally {
            require __DIR__ . "/../view/pagamento/visualizar-pagamento.php";
        }
    }

    public function remover(array $params)
    {
        $isAjax = !empty($_SERVER['HTTP_X_REQUESTED_WITH'])
            && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';

        try {
            $id        = $params['id'];
            $pagamento = PagamentoDAO::buscarId($id);
            if (empty($pagamento))
                throw new Exception("Pagamento não encontrado.");

            PagamentoDAO::deletar($pagamento);

            if ($isAjax) {
                header('Content-Type: application/json');
                echo json_encode([
                    'sucesso' => true,
                    'mensagem' => 'Pagamento removido com sucesso.'
                ]);
                exit;
            }
        } catch (Exception $ex) {
            if ($isAjax) {
                header('Content-Type: application/json');
                http_response_code(400);
                echo json_encode([
                    'sucesso' => false,
                    'mensagem' => $ex->getMessage()
                ]);
                exit;
            }
            echo "Falha ao remover pagamento. " . $ex->getMessage();
        } finally {
            if (!$isAjax) {
                header('Location: ' . BASE_URL . '/pagamentos');
                exit;
            }
        }
    }
}