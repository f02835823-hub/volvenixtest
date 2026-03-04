<?php

declare(strict_types=1);

namespace App\Controllers\Web;

use App\Models\Tool;

class CategoryController
{
    private const PER_PAGE = 10;

    public function __construct(private Tool $toolModel)
    {
    }

    public function show(string $slug): void
    {
        $page = $this->resolvePage();
        $result = $this->toolModel->getByCategorySlug($slug, $page, self::PER_PAGE);

        if ($result['total'] === 0) {
            http_response_code(404);
        }

        $categoryName = $result['categoryName'] ?? ucwords(str_replace('-', ' ', $slug));
        $title = sprintf('Best AI Tools in %s | Volvenix', $categoryName);
        $metaDescription = sprintf(
            'Explore ranked AI tools in %s with transparent scoring and weekly updates on Volvenix.',
            $categoryName
        );

        $tools = $result['tools'];
        $currentPage = $result['page'];
        $totalPages = $result['totalPages'];
        $basePath = '/category/' . rawurlencode($slug);
        $canonicalUrl = $this->buildCanonicalUrl($basePath, $currentPage);

        require dirname(__DIR__, 3) . '/templates/web/category.php';
    }

    private function resolvePage(): int
    {
        $rawPage = filter_input(INPUT_GET, 'page', FILTER_VALIDATE_INT);

        return ($rawPage !== null && $rawPage !== false && $rawPage > 0) ? $rawPage : 1;
    }

    private function buildCanonicalUrl(string $basePath, int $page): string
    {
        if ($page <= 1) {
            return $basePath;
        }

        return sprintf('%s?page=%d', $basePath, $page);
    }
}
