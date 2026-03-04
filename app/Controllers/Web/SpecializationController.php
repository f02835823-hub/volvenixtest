<?php

declare(strict_types=1);

namespace App\Controllers\Web;

use App\Models\Tool;

class SpecializationController
{
    public function __construct(private Tool $toolModel)
    {
    }

    public function show(string $slug): void
    {
        $page = isset($_GET['page']) ? (int) $_GET['page'] : 1;
        $result = $this->toolModel->getBySpecializationSlug($slug, $page, 10);

        if ($result['total'] === 0) {
            http_response_code(404);
        }

        $specializationName = $result['specializationName'] ?? ucwords(str_replace('-', ' ', $slug));
        $title = sprintf('Best %s AI Tools (Ranked)', $specializationName);

        $tools = $result['tools'];
        $currentPage = $result['page'];
        $totalPages = $result['totalPages'];
        $basePath = '/specialization/' . rawurlencode($slug);

        require dirname(__DIR__, 3) . '/templates/web/specialization.php';
    }
}
