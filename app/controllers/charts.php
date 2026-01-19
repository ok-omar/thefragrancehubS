<?php
require_once __DIR__ . '/../models/connection.php';
require_once __DIR__ . '/../models/DAO/user/read.php';
require_once __DIR__ . '/../models/DAO/fragrance/read.php';
require_once __DIR__ . '/common.php';


$search = false;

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



// Get the fragrances per page from the get request if the user changed it, else from the cookie
if (isset($_GET['rows-per-page'])) {
    setcookie('rows-per-page', $_GET['rows-per-page'], time() + (86400 * 30), "/");
    $rows_per_page = $_GET['rows-per-page'];
} elseif (isset($_COOKIE['rows-per-page'])) {
    $rows_per_page = $_COOKIE['rows-per-page'];
} else {
    $rows_per_page = 8;
}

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

require __DIR__ . '/../views/charts.view.php';

?>