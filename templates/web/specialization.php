<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?></title>
</head>
<body>
    <h1><?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?></h1>

    <?php if (empty($tools)): ?>
        <p>No tools found for this specialization yet.</p>
    <?php else: ?>
        <ol start="<?= (($currentPage - 1) * 10) + 1 ?>">
            <?php foreach ($tools as $index => $tool): ?>
                <?php
                    $fallbackRank = (($currentPage - 1) * 10) + $index + 1;
                    $position = $tool['rank_position'] ?? $fallbackRank;
                ?>
                <li>
                    <strong>#<?= (int) $position ?> <?= htmlspecialchars($tool['name'], ENT_QUOTES, 'UTF-8') ?></strong><br>
                    <?php if (!empty($tool['logo'])): ?>
                        <img src="<?= htmlspecialchars($tool['logo'], ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($tool['name'], ENT_QUOTES, 'UTF-8') ?> logo" width="48" height="48">
                    <?php endif; ?>
                </li>
            <?php endforeach; ?>
        </ol>
    <?php endif; ?>

    <?php if ($totalPages > 1): ?>
        <nav aria-label="Pagination">
            <?php for ($p = 1; $p <= $totalPages; $p++): ?>
                <?php if ($p === $currentPage): ?>
                    <strong><?= $p ?></strong>
                <?php else: ?>
                    <a href="<?= $basePath ?>?page=<?= $p ?>"><?= $p ?></a>
                <?php endif; ?>
            <?php endfor; ?>
        </nav>
    <?php endif; ?>
</body>
</html>
