<?php

namespace test\dao;

use dao\AluguelDAO;
use dao\ClienteDAO;
use dao\FuncionarioDAO;
use dao\PagamentoDAO;
use dao\VeiculoDAO;
use model\Aluguel;
use model\Cliente;
use model\Funcionario;
use model\Pagamento;
use model\Veiculo;
use PHPUnit\Framework\TestCase;

class DAOTest extends TestCase
{
    public function testInserirCliente()
    {
        $cliente = new Cliente();
        $cliente->setNome("João Teste");
        $cliente->setCpf("111.111.111-11");
        $cliente->setTelefone("(46) 91111-1111");
        $this->assertNotNull(ClienteDAO::salvar($cliente)->getId());
    }

    public function testListarClientes()
    {
        $this->assertNotNull(ClienteDAO::listar());
    }

    public function testAtualizarCliente()
    {
        $cliente = new Cliente();
        $cliente->setNome("Maria Teste");
        $cliente->setCpf("222.222.222-22");
        $cliente->setTelefone("(46) 92222-2222");
        $cliente = ClienteDAO::salvar($cliente);

        $cliente->setNome("Maria Editada");
        $this->assertEquals("Maria Editada", ClienteDAO::salvar($cliente)->getNome());
    }

    public function testDeletarCliente()
    {
        $cliente = new Cliente();
        $cliente->setNome("Pedro Deletar");
        $cliente->setCpf("333.333.333-33");
        $cliente->setTelefone("(46) 93333-3333");
        $cliente = ClienteDAO::salvar($cliente);
        $id = $cliente->getId();
        ClienteDAO::deletar($cliente);
        $this->assertNull(ClienteDAO::buscarId($id));
    }

    public function testInserirVeiculo()
    {
        $veiculo = new Veiculo();
        $veiculo->setModelo("Civic");
        $veiculo->setMarca("Honda");
        $veiculo->setAno(2022);
        $veiculo->setPlaca("TST-0001");
        $veiculo->setStatus("Disponivel");
        $this->assertNotNull(VeiculoDAO::salvar($veiculo)->getId());
    }

    public function testListarVeiculos()
    {
        $this->assertNotNull(VeiculoDAO::listar());
    }

    public function testBuscarDisponiveis()
    {
        $this->assertNotNull(VeiculoDAO::buscarDisponiveis());
    }

    public function testDeletarVeiculo()
    {
        $veiculo = new Veiculo();
        $veiculo->setModelo("Fit");
        $veiculo->setMarca("Honda");
        $veiculo->setAno(2020);
        $veiculo->setPlaca("TST-0002");
        $veiculo->setStatus("Disponivel");
        $veiculo = VeiculoDAO::salvar($veiculo);
        $id = $veiculo->getId();
        VeiculoDAO::deletar($veiculo);
        $this->assertNull(VeiculoDAO::buscarId($id));
    }

    public function testInserirFuncionario()
    {
        $funcionario = new Funcionario();
        $funcionario->setNome("Ana Teste");
        $funcionario->setCpf("444.444.444-44");
        $funcionario->setCargo("Atendente");
        $funcionario->setTelefone("(46) 94444-4444");
        $this->assertNotNull(FuncionarioDAO::salvar($funcionario)->getId());
    }

    public function testListarFuncionarios()
    {
        $this->assertNotNull(FuncionarioDAO::listar());
    }

    public function testDeletarFuncionario()
    {
        $funcionario = new Funcionario();
        $funcionario->setNome("Carlos Deletar");
        $funcionario->setCpf("555.555.555-55");
        $funcionario->setCargo("Gerente");
        $funcionario->setTelefone("(46) 95555-5555");
        $funcionario = FuncionarioDAO::salvar($funcionario);
        $id = $funcionario->getId();
        FuncionarioDAO::deletar($funcionario);
        $this->assertNull(FuncionarioDAO::buscarId($id));
    }

    public function testInserirAluguel()
    {
        $cliente = new Cliente();
        $cliente->setNome("Lucas Aluguel");
        $cliente->setCpf("666.666.666-66");
        $cliente->setTelefone("(46) 96666-6666");
        ClienteDAO::salvar($cliente);

        $veiculo = new Veiculo();
        $veiculo->setModelo("Corolla");
        $veiculo->setMarca("Toyota");
        $veiculo->setAno(2023);
        $veiculo->setPlaca("TST-0003");
        $veiculo->setStatus("Disponivel");
        VeiculoDAO::salvar($veiculo);

        $funcionario = new Funcionario();
        $funcionario->setNome("Julia Func");
        $funcionario->setCpf("777.777.777-77");
        $funcionario->setCargo("Atendente");
        $funcionario->setTelefone("(46) 97777-7777");
        FuncionarioDAO::salvar($funcionario);

        $aluguel = new Aluguel();
        $aluguel->setCliente($cliente);
        $aluguel->setVeiculo($veiculo);
        $aluguel->setFuncionario($funcionario);
        $aluguel->setDataInicio(new \DateTime('2026-01-01'));
        $aluguel->setDataFim(new \DateTime('2026-01-10'));
        $this->assertNotNull(AluguelDAO::salvar($aluguel)->getId());
    }

    public function testListarAlugueis()
    {
        $this->assertNotNull(AluguelDAO::listar());
    }

    public function testInserirPagamento()
    {
        $alugueis = AluguelDAO::listar();
        if (empty($alugueis)) {
            $this->markTestSkipped("Nenhum aluguel disponível para testar pagamento.");
        }

        $pagamento = new Pagamento();
        $pagamento->setAluguel($alugueis[0]);
        $pagamento->setValor(500.00);
        $pagamento->setDataPagamento(new \DateTime('2026-01-05'));
        $pagamento->setFormaPagamento("Pix");
        $this->assertNotNull(PagamentoDAO::salvar($pagamento)->getId());
    }

    public function testListarPagamentos()
    {
        $this->assertNotNull(PagamentoDAO::listar());
    }
}
