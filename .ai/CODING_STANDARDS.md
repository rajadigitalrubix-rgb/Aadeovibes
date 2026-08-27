# Coding Standards — Aadeo Vibes

## PHP Standards

- PHP 8.1+ syntax
- Strict types declared: `declare(strict_types=1);`
- PSR-12 code style
- Namespace: `AadeoVibes\App\...`

### File Naming

| Type           | Convention           | Example                   |
|----------------|----------------------|---------------------------|
| Classes        | PascalCase.php       | ProductController.php     |
| Interfaces     | PascalCase.php       | RepositoryInterface.php   |
| Helpers        | PascalCase.php       | Security.php              |
| Views          | kebab-case.php       | product-detail.php        |
| CSS            | kebab-case.css       | design-system.css         |
| JS             | camelCase.js         | cartManager.js            |

### Class Structure

```php
<?php
declare(strict_types=1);

namespace AadeoVibes\App\Controllers\Customer;

use AadeoVibes\App\Services\ProductService;
use AadeoVibes\App\Core\BaseController;

class ProductController extends BaseController
{
    public function __construct(
        private readonly ProductService $productService
    ) {}

    public function show(int $id): void
    {
        $product = $this->productService->findById($id);
        
        if (!$product) {
            $this->notFound();
            return;
        }

        $this->render('customer/products/detail', ['product' => $product]);
    }
}
```

### Method Docblocks

Use docblocks for public methods:
```php
/**
 * Apply a coupon to the cart.
 *
 * @param  string $code    Coupon code
 * @param  int    $cartId  Cart ID
 * @return array{discount: float, message: string}
 * @throws CouponExpiredException
 */
public function applyCoupon(string $code, int $cartId): array
```

### Repository Pattern

```php
// Repository: data access only
class ProductRepository
{
    public function findById(int $id): ?array { ... }
    public function findAll(array $filters, int $page, int $limit): array { ... }
    public function create(array $data): int { ... }
    public function update(int $id, array $data): bool { ... }
}

// Service: business logic only, calls repository
class ProductService
{
    public function __construct(private ProductRepository $repo) {}

    public function getProductForDisplay(int $id): ?array
    {
        $product = $this->repo->findById($id);
        if (!$product || $product['status'] !== 'published') {
            return null;
        }
        return $product;
    }
}
```

---

## JavaScript Standards

- Vanilla JavaScript (ES2020+)
- No jQuery
- No framework
- Modules as IIFE or ES modules (depending on browser support target)
- `const` by default, `let` when reassignment needed, never `var`
- Async/await for all async operations

### File Organization

```
public/assets/js/
├── main.js              ← Initializes all customer-facing JS
├── admin.js             ← Initializes all admin JS
└── modules/
    ├── cart.js          ← Cart CRUD operations
    ├── search.js        ← Search functionality
    ├── filters.js       ← Product filter behavior
    ├── gallery.js       ← Product image gallery
    ├── wishlist.js      ← Wishlist add/remove
    ├── toasts.js        ← Notification toasts
    ├── modals.js        ← Modal management
    └── admin/
        ├── datatable.js
        ├── charts.js
        └── ...
```

---

## CSS Standards

- CSS custom properties (variables) exclusively for design tokens
- BEM-style class naming for components
- No inline styles in HTML/PHP
- Mobile-first media queries

```css
/* BEM Example */
.product-card { ... }              /* Block */
.product-card__image { ... }       /* Element */
.product-card__image--hover { ... } /* Modifier */
.product-card--featured { ... }    /* Block modifier */
```

---

## HTML Standards

- Semantic HTML5 elements
- Single `<h1>` per page
- Meaningful alt text on all images
- All interactive elements have accessible labels
- Form inputs have associated `<label>` elements
- Unique IDs on all interactive elements

---

## Database Standards

- All SQL in Repository classes only
- PDO prepared statements — always
- Named placeholders preferred: `:id`, `:email`
- Monetary values: DECIMAL(12,2)
- All user timestamps: TIMESTAMP (UTC)
- Migrations numbered sequentially: `001_initial_schema.sql`

---

## Security Standards (code level)

```php
// ✅ Correct — prepared statement
$stmt = $db->prepare("SELECT * FROM products WHERE id = :id");
$stmt->execute([':id' => $id]);

// ❌ NEVER — string concatenation
$result = $db->query("SELECT * FROM products WHERE id = " . $id);

// ✅ Correct — output escaping
echo htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8');

// ❌ NEVER — raw output
echo $product['name'];
```

---

## Error Handling Standards

```php
// Controller level
try {
    $order = $this->orderService->create($data);
    $this->jsonSuccess(['order_id' => $order['id']]);
} catch (InsufficientStockException $e) {
    $this->jsonError('Some items are out of stock. Please update your cart.', 422);
} catch (\Exception $e) {
    $this->logError($e);
    $this->jsonError('Something went wrong. Please try again.', 500);
}
```

Users NEVER see exception messages, file paths, or stack traces.
