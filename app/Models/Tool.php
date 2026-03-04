<?php

declare(strict_types=1);

namespace App\Models;

use PDO;

class Tool
{
    public function __construct(private PDO $db)
    {
    }

    /**
     * Returns paginated tools for a category slug.
     *
     * Query shape avoids N+1 by loading tools + ranking + scores in one pass,
     * and uses LIMIT/OFFSET pagination.
     */
    public function getByCategorySlug(string $categorySlug, int $page = 1, int $perPage = 10): array
    {
        $page = max(1, $page);
        $perPage = max(1, $perPage);
        $offset = ($page - 1) * $perPage;

        $countSql = <<<'SQL'
            SELECT COUNT(*)
            FROM tools t
            INNER JOIN specializations s ON s.id = t.specialization_id
            INNER JOIN subcategories sc ON sc.id = s.subcategory_id
            INNER JOIN categories c ON c.id = sc.category_id
            WHERE c.slug = :slug
        SQL;

        $countStmt = $this->db->prepare($countSql);
        $countStmt->execute(['slug' => $categorySlug]);
        $total = (int) $countStmt->fetchColumn();

        $dataSql = <<<'SQL'
            SELECT
                t.id,
                t.name,
                t.slug,
                t.logo,
                t.description,
                s.name AS specialization_name,
                c.name AS category_name,
                tr.rank_position,
                ts.overall_score
            FROM tools t
            INNER JOIN specializations s ON s.id = t.specialization_id
            INNER JOIN subcategories sc ON sc.id = s.subcategory_id
            INNER JOIN categories c ON c.id = sc.category_id
            LEFT JOIN (
                SELECT tool_id, specialization_id, MIN(rank_position) AS rank_position
                FROM tool_rankings
                GROUP BY tool_id, specialization_id
            ) tr ON tr.tool_id = t.id
                AND tr.specialization_id = t.specialization_id
            LEFT JOIN (
                SELECT tool_id, MAX(overall_score) AS overall_score
                FROM tool_scores
                GROUP BY tool_id
            ) ts ON ts.tool_id = t.id
            WHERE c.slug = :slug
            ORDER BY
                CASE WHEN tr.rank_position IS NULL THEN 1 ELSE 0 END ASC,
                tr.rank_position ASC,
                ts.overall_score DESC,
                t.name ASC
            LIMIT :limit OFFSET :offset
        SQL;

        $stmt = $this->db->prepare($dataSql);
        $stmt->bindValue(':slug', $categorySlug, PDO::PARAM_STR);
        $stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();

        $tools = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return [
            'tools' => $tools,
            'total' => $total,
            'page' => $page,
            'perPage' => $perPage,
            'totalPages' => max(1, (int) ceil($total / $perPage)),
            'categoryName' => $tools[0]['category_name'] ?? null,
        ];
    }

    /**
     * Returns paginated tools for a specialization slug.
     */
    public function getBySpecializationSlug(string $specializationSlug, int $page = 1, int $perPage = 10): array
    {
        $page = max(1, $page);
        $perPage = max(1, $perPage);
        $offset = ($page - 1) * $perPage;

        $countSql = <<<'SQL'
            SELECT COUNT(*)
            FROM tools t
            INNER JOIN specializations s ON s.id = t.specialization_id
            WHERE s.slug = :slug
        SQL;

        $countStmt = $this->db->prepare($countSql);
        $countStmt->execute(['slug' => $specializationSlug]);
        $total = (int) $countStmt->fetchColumn();

        $dataSql = <<<'SQL'
            SELECT
                t.id,
                t.name,
                t.slug,
                t.logo,
                t.description,
                s.name AS specialization_name,
                tr.rank_position,
                ts.overall_score
            FROM tools t
            INNER JOIN specializations s ON s.id = t.specialization_id
            LEFT JOIN (
                SELECT tool_id, specialization_id, MIN(rank_position) AS rank_position
                FROM tool_rankings
                GROUP BY tool_id, specialization_id
            ) tr ON tr.tool_id = t.id
                AND tr.specialization_id = s.id
            LEFT JOIN (
                SELECT tool_id, MAX(overall_score) AS overall_score
                FROM tool_scores
                GROUP BY tool_id
            ) ts ON ts.tool_id = t.id
            WHERE s.slug = :slug
            ORDER BY
                CASE WHEN tr.rank_position IS NULL THEN 1 ELSE 0 END ASC,
                tr.rank_position ASC,
                ts.overall_score DESC,
                t.name ASC
            LIMIT :limit OFFSET :offset
        SQL;

        $stmt = $this->db->prepare($dataSql);
        $stmt->bindValue(':slug', $specializationSlug, PDO::PARAM_STR);
        $stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();

        $tools = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return [
            'tools' => $tools,
            'total' => $total,
            'page' => $page,
            'perPage' => $perPage,
            'totalPages' => max(1, (int) ceil($total / $perPage)),
            'specializationName' => $tools[0]['specialization_name'] ?? null,
        ];
    }
}
