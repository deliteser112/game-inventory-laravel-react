<?php

namespace App\OpenApi;

use OpenApi\Annotations as OA;

/**
 * @OA\Info(
 *     version="1.0.0",
 *     title="Inventory Service API",
 *     description="REST API for managing game inventory items. Includes Redis cache & RabbitMQ events."
 * )
 *
 * @OA\Server(
 *     url="http://localhost",
 *     description="Local (Docker + Nginx)"
 * )
 */
class OpenApi {}
