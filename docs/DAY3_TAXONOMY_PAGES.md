# Day 3 — Taxonomy Pages (Controller + Template Example)

This implementation supports the Day 3 routes:

- `/category/{slug}`
- `/specialization/{slug}`

## Route Wiring Example

```php
<?php
// public/index.php (example)

$uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';

if (preg_match('#^/category/([a-z0-9-]+)$#i', $uri, $matches) === 1) {
    $controller = new \App\Controllers\Web\CategoryController($toolModel);
    $controller->show($matches[1]);
    exit;
}

if (preg_match('#^/specialization/([a-z0-9-]+)$#i', $uri, $matches) === 1) {
    $controller = new \App\Controllers\Web\SpecializationController($toolModel);
    $controller->show($matches[1]);
    exit;
}
```

## Delivered Pieces

- `app/Controllers/Web/CategoryController.php`
- `app/Controllers/Web/SpecializationController.php`
- `app/Models/Tool.php`
- `templates/web/category.php`
- `templates/web/specialization.php`

## Behavior

- Fetches ranked tools via SQL with pagination (`LIMIT/OFFSET`).
- Orders by explicit ranking first, then score, then name.
- Generates SEO-friendly title + meta description + canonical URL.
- Renders paginated listing pages with previous/next links.
