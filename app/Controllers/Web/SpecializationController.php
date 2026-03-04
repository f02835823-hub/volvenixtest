<?php

declare(strict_types=1);

namespace App\Controllers\Web;

use App\Models\Tool;

class SpecializationController
{
    private const PER_PAGE = 10;

    public function __construct(private Tool $toolModel)
    {
    }

    public function show(string $slug): void
    {
        $page = $this->resolvePage();
        $result = $this->toolModel->getBySpecializationSlug($slug, $page, self::PER_PAGE);

        if ($result['total'] === 0) {
            http_response_code(404);
        }

        $specializationName = $result['specializationName'] ?? ucwords(str_replace('-', ' ', $slug));
        $title = sprintf('Best %s AI Tools (Ranked) | Volvenix', $specializationName);
        $metaDescription = sprintf(
            'Compare ranked %s AI tools with scores, summaries, and weekly intelligence updates from Volvenix.',
            $specializationName
        );

        $tools = $result['tools'];
        $currentPage = $result['page'];
        $totalPages = $result['totalPages'];
        $basePath = '/specialization/' . rawurlencode($slug);
        $canonicalUrl = $this->buildCanonicalUrl($basePath, $currentPage);

        require dirname(__DIR__, 3) . '/templates/web/specialization.php';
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
