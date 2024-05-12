<?php

require_once('../database/connection.db.php');
require_once('../database/Size.class.php');
require_once('../database/Category.class.php');
require_once('../database/items.class.php');
require_once('../database/Condition.class.php');
require_once('../database/users.class.php');


$db = getDatabaseConnection();


if (isset($_POST['Select'])) {
    $select = $_POST['Select'];
    $username = $_POST['Username'] ?? null;
    $name = $_POST['Name'] ?? null;

    switch ($select) {
        case 'Admin':
            if($username){
                promoteToAdmin($db, $username);
            }
            break;
        case 'Size':
            if($name && !verify_if_size_exists($db, $name)){
                addSize($db, $name);
            }
            break;
        case 'Condition':
            if($name && !verify_if_condition_exists($db, $name)){
                addCondition($db, $name);
            }
            break;
        case 'Category':
            if($name && !verify_if_category_exists($db, $name)){
                addCategory($db, $name);
            }
            break;
        default:
            header("Location: ../pages/admin.php");
            exit;
    }

    header("Location: ../pages/admin.php");
    exit;
} 

?>