<?php

namespace model;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'tb_funcionario')]
class Funcionario extends GenericModel
{
    #[ORM\Column(type: 'string')]
    private $nome;

    #[ORM\Column(type: 'string')]
    private $cpf;

    #[ORM\Column(type: 'string')]
    private $cargo;

    #[ORM\Column(type: 'string')]
    private $telefone;

    #[ORM\Column(type: 'string', nullable: true)]
    private $urlFoto;

    public function getNome() { return $this->nome; }
    public function setNome($nome): void { $this->nome = $nome; }

    public function getCpf() { return $this->cpf; }
    public function setCpf($cpf): void { $this->cpf = $cpf; }

    public function getCargo() { return $this->cargo; }
    public function setCargo($cargo): void { $this->cargo = $cargo; }

    public function getTelefone() { return $this->telefone; }
    public function setTelefone($telefone): void { $this->telefone = $telefone; }

    public function getUrlFoto() { return $this->urlFoto; }
    public function setUrlFoto($urlFoto): void { $this->urlFoto = $urlFoto; }
}
