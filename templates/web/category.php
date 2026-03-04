<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?></title>
    <meta name="description" content="<?= htmlspecialchars($metaDescription, ENT_QUOTES, 'UTF-8') ?>">
    <link rel="canonical" href="<?= htmlspecialchars($canonicalUrl, ENT_QUOTES, 'UTF-8') ?>">
</head>
<body>
    <h1><?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?></h1>

    <?php if (empty($tools)): ?>
        <p>No tools found in this category yet.</p>
    <?php else: ?>
        <ol start="<?= (($currentPage - 1) * 10) + 1 ?>">
            <?php foreach ($tools as $index => $tool): ?>
                <?php
                    $fallbackRank = (($currentPage - 1) * 10) + $index + 1;
                    $position = $tool['rank_position'] ?? $fallbackRank;
                ?>
                <li>
                    <article>
                        <h2>#<?= (int) $position ?> <?= htmlspecialchars($tool['name'], ENT_QUOTES, 'UTF-8') ?></h2>
                        <?php if (!empty($tool['logo'])): ?>
                            <img src="<?= htmlspecialchars($tool['logo'], ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($tool['name'], ENT_QUOTES, 'UTF-8') ?> logo" width="48" height="48" loading="lazy">
                        <?php endif; ?>
                        <?php if (isset($tool['overall_score']) && $tool['overall_score'] !== null): ?>
                            <p>Score: <?= number_format((float) $tool['overall_score'], 1) ?>/100</p>
                        <?php endif; ?>
                        <?php if (!empty($tool['specialization_name'])): ?>
                            <p>Specialization: <?= htmlspecialchars($tool['specialization_name'], ENT_QUOTES, 'UTF-8') ?></p>
                        <?php endif; ?>
                        <?php if (!empty($tool['description'])): ?>
                            <p><?= htmlspecialchars($tool['description'], ENT_QUOTES, 'UTF-8') ?></p>
                        <?php endif; ?>
                    </article>
                </li>
            <?php endforeach; ?>
        </ol>
    <?php endif; ?>

    <?php if ($totalPages > 1): ?>
        <nav aria-label="Pagination">
            <?php if ($currentPage > 1): ?>
                <a href="<?= $basePath ?>?page=<?= $currentPage - 1 ?>" rel="prev">Previous</a>
            <?php endif; ?>

            <?php for ($p = 1; $p <= $totalPages; $p++): ?>
                <?php if ($p === $currentPage): ?>
                    <strong><?= $p ?></strong>
                <?php else: ?>
                    <a href="<?= $basePath ?>?page=<?= $p ?>"><?= $p ?></a>
                <?php endif; ?>
            <?php endfor; ?>

            <?php if ($currentPage < $totalPages): ?>
                <a href="<?= $basePath ?>?page=<?= $currentPage + 1 ?>" rel="next">Next</a>
            <?php endif; ?>
        </nav>
    <?php endif; ?>
</body>
</html>
