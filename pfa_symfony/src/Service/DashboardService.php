<?php

namespace App\Service;

use Doctrine\DBAL\Connection;

class DashboardService
{
    public function __construct(private Connection $conn) {}

    public function getTotals(): array
    {
        return [
            'totalClients' => (int) $this->conn->fetchOne('SELECT COUNT(*) FROM Client'),
            'totalUsers'   => (int) $this->conn->fetchOne('SELECT COUNT(*) FROM Utilisateur'),
        ];
    }

 public function getClientsStatus(): array
{
    return [
        'activeClients' => (int) $this->conn->fetchOne(
            "SELECT COUNT(*) FROM client WHERE status = 'ACTIVE'"
        ),
        'inactiveClients' => (int) $this->conn->fetchOne(
            "SELECT COUNT(*) FROM client WHERE status = 'INACTIVE'"
        ),
    ];
}


    public function getRolesStats(): array
    {
        return $this->conn->fetchAllAssociative("
            SELECT role, COUNT(*) AS total
            FROM Utilisateur
            GROUP BY role
        ");
    }

    public function getClientsByMonth(): array
    {
        return $this->conn->fetchAllAssociative("
            SELECT DATE_FORMAT(created_at, '%Y-%m') AS month, COUNT(*) AS total
            FROM Client
            GROUP BY month
            ORDER BY month
        ");
    }

    public function getDashboardData(): array
    {
        return array_merge(
            $this->getTotals(),
            $this->getClientsStatus(),
            [
                'rolesStats'     => $this->getRolesStats(),
                'clientsByMonth' => $this->getClientsByMonth(),
            ]
        );
    }
}
