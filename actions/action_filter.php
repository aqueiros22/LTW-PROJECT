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

$filteredItems = getItems($db, $price_filter, $condition_filter, $category_filter, $size_filter);
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if($filteredItems != null){
drawItems($filteredItems);
}
else{
    echo "<p style='color: black; font-size: 30px; text-align: center; font-family: Arial;'>No items match your filter criteria.</p>";
}

?>
