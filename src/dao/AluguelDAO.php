<?php

namespace dao;

use Exception;
use model\Aluguel;
use utils\Conexao;

class AluguelDAO extends GenericDAO
{
    protected static $modelClass = Aluguel::class;

    public static function buscarPorCliente($idCliente)
    {
        try {
            $em         = Conexao::getEntityManager();
            $repository = $em->getRepository(Aluguel::class);
            return $repository->findBy(['cliente' => $idCliente]);
        } catch (Exception $ex) {
            throw new Exception("Falha ao buscar aluguéis por cliente. " . $ex->getMessage());
        }
    }

    public static function buscarPorVeiculo($idVeiculo)
    {
        try {
            $em         = Conexao::getEntityManager();
            $repository = $em->getRepository(Aluguel::class);
            return $repository->findBy(['veiculo' => $idVeiculo]);
        } catch (Exception $ex) {
            throw new Exception("Falha ao buscar aluguéis por veículo. " . $ex->getMessage());
        }
    }

    public static function buscarPorFuncionario($idFuncionario)
    {
        try {
            $em         = Conexao::getEntityManager();
            $repository = $em->getRepository(Aluguel::class);
            return $repository->findBy(['funcionario' => $idFuncionario]);
        } catch (Exception $ex) {
            throw new Exception("Falha ao buscar aluguéis por funcionário. " . $ex->getMessage());
        }
    }
}