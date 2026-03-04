<?php

declare(strict_types=1);

namespace App\Controllers\Web;

use App\Models\Tool;

class CategoryController
{
    public function __construct(private Tool $toolModel)
    {
    }

    public function show(string $slug): void
    {
        $page = isset($_GET['page']) ? (int) $_GET['page'] : 1;
        $result = $this->toolModel->getByCategorySlug($slug, $page, 10);

        if ($result['total'] === 0) {
            http_response_code(404);
        }

        $categoryName = $result['categoryName'] ?? ucwords(str_replace('-', ' ', $slug));
        $title = sprintf('Best AI Tools in %s | Volvenix', $categoryName);

        $tools = $result['tools'];
        $currentPage = $result['page'];
        $totalPages = $result['totalPages'];
        $basePath = '/category/' . rawurlencode($slug);

        require dirname(__DIR__, 3) . '/templates/web/category.php';
    }
}
