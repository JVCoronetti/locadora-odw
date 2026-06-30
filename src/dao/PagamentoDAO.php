<?php

namespace dao;

use Exception;
use model\Pagamento;
use utils\Conexao;

class PagamentoDAO extends GenericDAO
{
    protected static $modelClass = Pagamento::class;

    public static function buscarPorAluguel($idAluguel)
    {
        try {
            $em         = Conexao::getEntityManager();
            $repository = $em->getRepository(Pagamento::class);
            return $repository->findBy(['aluguel' => $idAluguel]);
        } catch (Exception $ex) {
            throw new Exception("Falha ao buscar pagamentos por aluguel. " . $ex->getMessage());
        }
    }
}