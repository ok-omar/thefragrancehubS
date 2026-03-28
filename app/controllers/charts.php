<?php
require_once __DIR__ . '/../models/connection.php';
require_once __DIR__ . '/../models/DAO/user/read.php';
require_once __DIR__ . '/../models/DAO/fragrance/read.php';
require_once __DIR__ . '/common.php';


$search = false;

const ALLOWED_ROWS_PER_PAGE = [8, 16, 24];
const DEFAULT_ROWS_PER_PAGE = 8;

// check if the user searched
if (isset($_POST["search"])) {
    $search = true;
    $search_term = $_POST["search"];
}

// Get the order of fragrances in the page
if (isset($_GET['order'])) {
    setcookie('ORDER', $_GET['order'], time() + (86400 * 30), "/");
    $fragrance_order = $_GET['order'];
} elseif (isset($_COOKIE['ORDER'])) {
    $fragrance_order = $_COOKIE['ORDER'];
} else {
    $fragrance_order = 'default';
}



// Get the fragrances per page from GET if valid, otherwise from cookie/default
$rows_per_page = resolveRowsPerPage($_GET['rows-per-page'] ?? null, $_COOKIE['rows-per-page'] ?? null);

// Get current page from URL parameter if set
$current_page = isset($_GET['page-number']) ? $_GET['page-number'] : 1;

// Ensure minimum page is the first page
$current_page = max(1, $current_page);

// Calculate total pages
$total_fragrances = count(getAllfragrances($pdo));
$pages = ceil($total_fragrances / $rows_per_page);

// Ensure maximum page is the last page 
$current_page = min($current_page, $pages);

// Calculate the fragrance range to get from the database
$start = ($current_page - 1) * $rows_per_page;
$fragrances = getFragranceInRange($pdo, $start, $rows_per_page, $fragrance_order);

if (strlen($search) > 0) {
    $fragrances = searchFragrances($fragrances, strtolower($search_term));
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

require __DIR__ . '/../views/charts.view.php';

?>