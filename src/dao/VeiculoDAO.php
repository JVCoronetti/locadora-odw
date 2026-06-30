<?php

namespace dao;

use Exception;
use model\Veiculo;
use utils\Conexao;

class VeiculoDAO extends GenericDAO
{
    protected static $modelClass = Veiculo::class;

    public static function buscarDisponiveis()
    {
        try {
            $em         = Conexao::getEntityManager();
            $repository = $em->getRepository(Veiculo::class);
            return $repository->findBy(['status' => 'Disponivel']);
        } catch (Exception $ex) {
            throw new Exception("Falha ao buscar veículos disponíveis. " . $ex->getMessage());
        }
    }
}
