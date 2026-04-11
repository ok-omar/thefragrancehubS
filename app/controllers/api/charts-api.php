<?php
require_once __DIR__ . '/../../models/connection.php';
require_once __DIR__ . '/../../models/DAO/user/read.php';
require_once __DIR__ . '/../../models/DAO/fragrance/read.php';
require_once __DIR__ . '/../common.php';

const ALLOWED_ROWS_PER_PAGE = [8, 16, 24];
const DEFAULT_ROWS_PER_PAGE = 8;

function renderFragranceCards(array $fragrances): string {
    ob_start();
    foreach ($fragrances as $fragrance):
        ?>
            <div class="card">
                <div class="card-image-container">
                    <img src="<?= htmlspecialchars($fragrance['image_url']) ?>" alt="<?= htmlspecialchars($fragrance['name']) ?>">
                    <?php if (isLoggedIn()): ?>
                        <div class="brand-badge-overlay"><?= htmlspecialchars($fragrance['brand']) ?></div>
                        <div class="favorite-icon"></div>

                        <a class="edit-pill" href="../../index.php?action=fragrance&id=<?= urlencode($fragrance['id']) ?>">Edit</a>

                        <form method="POST" action="../../index.php?action=delete_fragrance&id=<?= urlencode($fragrance['id']) ?>" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this fragrance?');">
                            <button type="submit" class="delete-pill" title="Delete Fragrance">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                                </svg>
                            </button>
                        </form>
                    <?php endif; ?>
                </div>
                <div class="card-content">
                    <p class="card-name"><?= htmlspecialchars($fragrance['name']) ?></p>
                    <?php if (isLoggedIn()): ?>
                        <div class="card-details">
                            <span class="gender-badge gender-<?= strtolower($fragrance['gender']) ?>">
                                <?= ucfirst($fragrance['gender']) ?>
                            </span>
                            <?php if (!empty($fragrance['price'])): ?>
                                <span class="price-badge">$<?= number_format($fragrance['price'], 2) ?></span>
                            <?php endif; ?>
                        </div>
                        <?php if (!empty($fragrance['longevity']) || !empty($fragrance['sillage'])): ?>
                            <div class="card-stats">
                                <?php if (!empty($fragrance['longevity'])): ?>
                                    <span class="stat-pill">Longevity: <?= htmlspecialchars($fragrance['longevity']) ?></span>
                                <?php endif; ?>
                                <?php if (!empty($fragrance['sillage'])): ?>
                                    <span class="stat-pill">Sillage: <?= htmlspecialchars($fragrance['sillage']) ?></span>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>
            </div>
        <?php
    endforeach;

    return ob_get_clean();
}

function searchFragrances($fragrances, $search_string) {
    $filteredArray = [];
    foreach ($fragrances as $fragrance) {
        if (str_contains(strtolower($fragrance['name']), $search_string) ||
            str_contains(strtolower($fragrance['brand']), $search_string)) {
            $filteredArray[] = $fragrance;
        }
    }
    return $filteredArray;
}

function resolveRowsPerPage($rowsFromGet, $rowsFromCookie) {
    $validatedGetRows = validateRowsPerPage($rowsFromGet);
    if ($validatedGetRows !== null) {
        setcookie('rows-per-page', (string)$validatedGetRows, time() + (86400 * 30), "/");
        return $validatedGetRows;
    }

    $validatedCookieRows = validateRowsPerPage($rowsFromCookie);
    if ($validatedCookieRows !== null) {
        return $validatedCookieRows;
    }

    return DEFAULT_ROWS_PER_PAGE;
}

function validateRowsPerPage($rowsPerPageValue) {
    if ($rowsPerPageValue === null || $rowsPerPageValue === '') {
        return null;
    }

    $rowsPerPage = filter_var($rowsPerPageValue, FILTER_VALIDATE_INT);
    if ($rowsPerPage === false) {
        return null;
    }

    if (!in_array($rowsPerPage, ALLOWED_ROWS_PER_PAGE, true)) {
        return null;
    }

    return $rowsPerPage;
}

function buildAjaxFragranceResponse(array $fragrances, int $current_page, int $pages, int $rows_per_page, string $fragrance_order): array {
    return [
        'cardsHtml' => renderFragranceCards($fragrances),
        'pagination' => [
            'currentPage' => $current_page,
            'totalPages' => $pages,
            'rowsPerPage' => $rows_per_page,
            'order' => $fragrance_order,
        ],
    ];
}

$search_term = $_POST['search'] ?? null;

if (isset($_GET['order'])) {
    setcookie('ORDER', $_GET['order'], time() + (86400 * 30), "/");
    $fragrance_order = $_GET['order'];
} elseif (isset($_COOKIE['ORDER'])) {
    $fragrance_order = $_COOKIE['ORDER'];
} else {
    $fragrance_order = 'default';
}

$rows_per_page = resolveRowsPerPage($_GET['rows-per-page'] ?? null, $_COOKIE['rows-per-page'] ?? null);

$current_page = isset($_GET['page-number']) ? $_GET['page-number'] : 1;
$current_page = max(1, $current_page);

$total_fragrances = count(getAllfragrances($pdo));
$pages = ceil($total_fragrances / $rows_per_page);
$current_page = min($current_page, $pages);

$start = ($current_page - 1) * $rows_per_page;
$fragrances = getFragranceInRange($pdo, $start, $rows_per_page, $fragrance_order);

if ($search_term !== null && $search_term !== '') {
    $fragrances = searchFragrances($fragrances, strtolower($search_term));
}

header('Content-Type: application/json; charset=utf-8');
echo json_encode(buildAjaxFragranceResponse($fragrances, (int) $current_page, (int) $pages, (int) $rows_per_page, $fragrance_order));
exit;