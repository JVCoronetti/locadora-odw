<?php

namespace model;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'tb_aluguel')]
class Aluguel extends GenericModel
{
    #[ORM\ManyToOne(targetEntity: Cliente::class)]
    #[ORM\JoinColumn(name: 'id_cliente', referencedColumnName: 'id')]
    private $cliente;

    #[ORM\ManyToOne(targetEntity: Veiculo::class)]
    #[ORM\JoinColumn(name: 'id_veiculo', referencedColumnName: 'id')]
    private $veiculo;

    #[ORM\ManyToOne(targetEntity: Funcionario::class)]
    #[ORM\JoinColumn(name: 'id_funcionario', referencedColumnName: 'id')]
    private $funcionario;

    #[ORM\Column(type: 'date')]
    private $dataInicio;

    #[ORM\Column(type: 'date')]
    private $dataFim;

    public function getCliente() { return $this->cliente; }
    public function setCliente($cliente): void { $this->cliente = $cliente; }

    public function getVeiculo() { return $this->veiculo; }
    public function setVeiculo($veiculo): void { $this->veiculo = $veiculo; }

    public function getFuncionario() { return $this->funcionario; }
    public function setFuncionario($funcionario): void { $this->funcionario = $funcionario; }

    public function getDataInicio() { return $this->dataInicio; }
    public function setDataInicio($dataInicio): void { $this->dataInicio = $dataInicio; }

    public function getDataFim() { return $this->dataFim; }
    public function setDataFim($dataFim): void { $this->dataFim = $dataFim; }
}
