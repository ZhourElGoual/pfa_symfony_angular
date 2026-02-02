<?php

namespace App\Controller\admin;

use App\Service\DashboardService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

class AdminDashboardController extends AbstractController
{
    public function __construct(private DashboardService $dashboardService) {}

    // =====================
    // PAGE HTML
    // =====================
    #[Route('/admin/dashboard', name: 'admin_dashboard')]
    public function index(): Response
    {
        return $this->render(
            'admin_dashboard/index.html.twig',
            $this->dashboardService->getDashboardData()
        );
    }

    // =====================
    // API JSON
    // =====================
    #[Route('/api/dashboard', name: 'api_dashboard', methods: ['GET'])]
    public function apiDashboard(): JsonResponse
    {
        return $this->json(
            $this->dashboardService->getDashboardData()
        );
    }
}
