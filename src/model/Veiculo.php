<?php

namespace model;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'tb_veiculo')]
class Veiculo extends GenericModel
{
    #[ORM\Column(type: 'string')]
    private $modelo;

    #[ORM\Column(type: 'string')]
    private $marca;

    #[ORM\Column(type: 'integer')]
    private $ano;

    #[ORM\Column(type: 'string')]
    private $placa;

    #[ORM\Column(type: 'string')]
    private $status;

    #[ORM\Column(type: 'string', nullable: true)]
    private $urlFoto;

    public function getModelo() { return $this->modelo; }
    public function setModelo($modelo): void { $this->modelo = $modelo; }

    public function getMarca() { return $this->marca; }
    public function setMarca($marca): void { $this->marca = $marca; }

    public function getAno() { return $this->ano; }
    public function setAno($ano): void { $this->ano = $ano; }

    public function getPlaca() { return $this->placa; }
    public function setPlaca($placa): void { $this->placa = $placa; }

    public function getStatus() { return $this->status; }
    public function setStatus($status): void { $this->status = $status; }

    public function getUrlFoto() { return $this->urlFoto; }
    public function setUrlFoto($urlFoto): void { $this->urlFoto = $urlFoto; }
}
