<?php

namespace App\Repository;

use Doctrine\ORM\EntityRepository;

class CentreRepository extends EntityRepository
{
    public function findCentreByProvincia($provincia) {
        $con = $this->getEntityManager()->getConnection();

        $sql = '
            SELECT c.codi, c.centre, p.nom
            FROM centre c
            INNER JOIN provincia p ON c.provincia_id = p.id
            WHERE p.nom = :provincia
        ';

        $result = $con->executeQuery($sql, ['provincia' => $provincia]);

        return $result->fetchAllAssociative();
    }
}