<?php

namespace test\model;

use model\Aluguel;
use model\Cliente;
use model\Funcionario;
use model\Pagamento;
use model\Veiculo;
use PHPUnit\Framework\TestCase;

class ModelTest extends TestCase
{
    public function testCriarCliente()
    {
        $cliente = new Cliente();
        $cliente->setNome("João Silva");
        $cliente->setCpf("123.456.789-00");
        $cliente->setTelefone("(46) 99999-9999");
        $this->assertEquals("João Silva", $cliente->getNome());
        $this->assertEquals("123.456.789-00", $cliente->getCpf());
        $this->assertEquals("(46) 99999-9999", $cliente->getTelefone());
    }

    public function testCriarVeiculo()
    {
        $veiculo = new Veiculo();
        $veiculo->setModelo("Civic");
        $veiculo->setMarca("Honda");
        $veiculo->setAno(2022);
        $veiculo->setPlaca("ABC-1234");
        $veiculo->setStatus("Disponivel");
        $this->assertEquals("Civic", $veiculo->getModelo());
        $this->assertEquals("Disponivel", $veiculo->getStatus());
    }

    public function testCriarFuncionario()
    {
        $funcionario = new Funcionario();
        $funcionario->setNome("Maria Santos");
        $funcionario->setCpf("987.654.321-00");
        $funcionario->setCargo("Atendente");
        $funcionario->setTelefone("(46) 88888-8888");
        $this->assertEquals("Maria Santos", $funcionario->getNome());
        $this->assertEquals("Atendente", $funcionario->getCargo());
    }

    public function testCriarAluguel()
    {
        $aluguel = new Aluguel();
        $aluguel->setCliente(new Cliente());
        $aluguel->setVeiculo(new Veiculo());
        $aluguel->setFuncionario(new Funcionario());
        $aluguel->setDataInicio(new \DateTime('2026-01-01'));
        $aluguel->setDataFim(new \DateTime('2026-01-10'));
        $this->assertNotNull($aluguel->getCliente());
        $this->assertEquals('2026-01-01', $aluguel->getDataInicio()->format('Y-m-d'));
    }

    public function testCriarPagamento()
    {
        $pagamento = new Pagamento();
        $pagamento->setAluguel(new Aluguel());
        $pagamento->setValor(350.00);
        $pagamento->setDataPagamento(new \DateTime('2026-01-05'));
        $pagamento->setFormaPagamento("Pix");
        $this->assertEquals(350.00, $pagamento->getValor());
        $this->assertEquals("Pix", $pagamento->getFormaPagamento());
    }
}
