<?php

declare(strict_types = 1);

session_start();

require_once('../database/connection.db.php');
require_once('../database/items.class.php');
require_once('../Template/common.tpl.php');
require_once('../Template/item.tpl.php');
require_once('../database/Category.class.php');
require_once('../database/Size.class.php');
require_once('../database/Condition.class.php');

$db = getDatabaseConnection();

$price_filter = isset($_POST['price']) ? $_POST['price'] : '-1';
$category_filter = isset($_POST['category']) ? $_POST['category'] : '';
$condition_filter = isset($_POST['condition']) ? $_POST['condition'] : '';
$size_filter = isset($_POST['size']) ? $_POST['size'] : '';

$items = getItems($db, '-1', '', '');
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if (isset($_SESSION['_Username'])) {
    drawHeaderwithoutLogin();
} else {
    drawHeader();
}
drawfilter($db);
$filteredItems = getItems($db, $price_filter, $condition_filter, $category_filter, $size_filter);
if($filteredItems != null){
    drawItems($filteredItems);
}
else{
    echo "No items match your filter criteria.";
}