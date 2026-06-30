<?php

namespace controller;

use dao\AluguelDAO;
use dao\ClienteDAO;
use Exception;
use model\Cliente;
use utils\FileUpload;
use dao\PagamentoDAO;
use dao\VeiculoDAO;

class ClienteController
{
    public function novo()
    {
        $cliente = new Cliente();
        require __DIR__ . "/../view/cliente/cadastro-cliente.php";
    }

    public function cadastrar()
    {
        try {
            $id       = filter_input(INPUT_POST, 'id', FILTER_SANITIZE_NUMBER_INT);
            $nome     = filter_input(INPUT_POST, 'nome', FILTER_SANITIZE_SPECIAL_CHARS);
            $cpf      = filter_input(INPUT_POST, 'cpf', FILTER_SANITIZE_SPECIAL_CHARS);
            $telefone = filter_input(INPUT_POST, 'telefone', FILTER_SANITIZE_SPECIAL_CHARS);

            $cliente = $id ? ClienteDAO::buscarId($id) : new Cliente();
            if (empty($cliente))
                throw new Exception("Cliente não encontrado.");

            $cliente->setNome($nome);
            $cliente->setCpf($cpf);
            $cliente->setTelefone($telefone);

            $fotoAntiga = null;
            $upload     = null;

            if (!empty($_FILES["foto_cliente"]["tmp_name"])) {
                if (!empty($cliente->getUrlFoto())) {
                    $fotoAntiga = $cliente->getUrlFoto();
                }
                $upload = FileUpload::uploadImagem(
                    "clientes",
                    $_FILES["foto_cliente"]["tmp_name"],
                    uniqid("cliente_")
                );
                $cliente->setUrlFoto($upload['secure_url']);
            }

            ClienteDAO::salvar($cliente);

            if (!empty($fotoAntiga)) {
                FileUpload::deletarImagem("clientes", $fotoAntiga);
            }

            header('Location: ' . BASE_URL . '/clientes');
        } catch (Exception $ex) {
            if (!empty($upload['secure_url'])) {
                FileUpload::deletarImagem("clientes", $upload['secure_url']);
            }
            echo 'Falha ao salvar cliente. ' . $ex->getMessage();
            header('Location: ' . BASE_URL . '/clientes/novo');
        } finally {
            exit;
        }
    }

    public function editar(array $params)
    {
        try {
            $id      = $params['id'];
            $cliente = ClienteDAO::buscarId($id);
            if (empty($cliente))
                throw new Exception("Cliente não encontrado.");
        } catch (Exception $ex) {
            echo "Falha ao buscar cliente. " . $ex->getMessage();
        } finally {
            require __DIR__ . "/../view/cliente/cadastro-cliente.php";
        }
    }

    public function listar()
    {
        try {
            $clientes = ClienteDAO::listar();
        } catch (Exception $ex) {
            echo "Falha ao listar os clientes. " . $ex->getMessage();
        } finally {
            require __DIR__ . "/../view/cliente/lista-clientes.php";
        }
    }

    public function buscar(array $params)
    {
        try {
                $id      = $params['id'];
                $cliente = ClienteDAO::buscarId($id);
                if (empty($cliente))
                    throw new Exception("Cliente não encontrado.");
            } catch (Exception $ex) {
                echo "Falha ao buscar cliente. " . $ex->getMessage();
            } finally {
                require __DIR__ . "/../view/cliente/visualizar-cliente.php";
            }
        }   

        public function remover(array $params)
    {
        $isAjax = !empty($_SERVER['HTTP_X_REQUESTED_WITH'])
            && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';

        try {
            $id      = $params['id'];
            $cliente = ClienteDAO::buscarId($id);
            if (empty($cliente))
                throw new Exception("Cliente não encontrado.");

            $alugueis = AluguelDAO::buscarPorCliente($id);
            foreach ($alugueis as $aluguel) {
                $pagamentos = PagamentoDAO::buscarPorAluguel($aluguel->getId());
                foreach ($pagamentos as $pagamento) {
                    PagamentoDAO::deletar($pagamento);
                }
                $veiculo = $aluguel->getVeiculo();
                $veiculo->setStatus('Disponivel');
                VeiculoDAO::salvar($veiculo);
                AluguelDAO::deletar($aluguel);
            }   

            ClienteDAO::deletar($cliente);

            if (!empty($cliente->getUrlFoto())) {
                FileUpload::deletarImagem("clientes", $cliente->getUrlFoto());
            }

            if ($isAjax) {
                header('Content-Type: application/json');
                echo json_encode(['sucesso' => true, 'mensagem' => 'Cliente removido com sucesso.']);
                exit;
            }
        } catch (Exception $ex) {
            if ($isAjax) {
                header('Content-Type: application/json');
                http_response_code(400);
                echo json_encode(['sucesso' => false, 'mensagem' => $ex->getMessage()]);
                exit;
            }
            echo "Falha ao remover cliente. " . $ex->getMessage();
        } finally {
            if (!$isAjax) {
                header('Location: ' . BASE_URL . '/clientes');
                exit;
            }
        }
    }
}