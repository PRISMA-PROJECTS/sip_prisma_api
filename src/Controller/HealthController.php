<?php

declare(strict_types=1);

namespace App\Controller;

use Doctrine\DBAL\Connection;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class HealthController
{
    #[Route('/api/health', name: 'api_health', methods: ['GET'])]
    public function __invoke(Connection $connection): JsonResponse
    {
        $databaseStatus = 'up';

        try {
            $connection->fetchOne('SELECT 1');
        } catch (\Exception) {
            $databaseStatus = 'down';
        }

        $healthy = $databaseStatus === 'up';

        return new JsonResponse(
            [
                'status' => $healthy ? 'healthy' : 'unhealthy',
                'service' => 'sip-prisma-api',
                'checks' => [
                    'application' => 'up',
                    'database' => $databaseStatus,
                ],
            ],
            $healthy
                ? Response::HTTP_OK
                : Response::HTTP_SERVICE_UNAVAILABLE,
            [
                'Cache-Control' => 'no-store',
            ]
        );
    }
}
