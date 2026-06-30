<?php

namespace model;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'tb_pagamento')]
class Pagamento extends GenericModel
{
    #[ORM\ManyToOne(targetEntity: Aluguel::class)]
    #[ORM\JoinColumn(name: 'id_aluguel', referencedColumnName: 'id')]
    private $aluguel;

    #[ORM\Column(type: 'float')]
    private $valor;

    #[ORM\Column(type: 'date')]
    private $dataPagamento;

    #[ORM\Column(type: 'string')]
    private $formaPagamento;

    public function getAluguel() { return $this->aluguel; }
    public function setAluguel($aluguel): void { $this->aluguel = $aluguel; }

    public function getValor() { return $this->valor; }
    public function setValor($valor): void { $this->valor = $valor; }

    public function getDataPagamento() { return $this->dataPagamento; }
    public function setDataPagamento($dataPagamento): void { $this->dataPagamento = $dataPagamento; }

    public function getFormaPagamento() { return $this->formaPagamento; }
    public function setFormaPagamento($formaPagamento): void { $this->formaPagamento = $formaPagamento; }
}
