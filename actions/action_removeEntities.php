<?php

require_once('../database/connection.db.php');
require_once('../database/Size.class.php');
require_once('../database/Category.class.php');
require_once('../database/Items.class.php');
require_once('../database/Condition.class.php');
require_once('../database/users.class.php');


$db = getDatabaseConnection();


if (isset($_POST['Select'])) {
    $select = $_POST['Select'];

    switch ($select) {
        case 'Admin':
            if(isset($_POST['Username']) && verify_if_user_exists($db, $_POST['Username'])){
                demoteFromAdmin($db, $_POST['Username']);
                header("Location: ../pages/admin.php");
                exit;
            }
            break;
        case 'Size':
            if(isset($_POST['_Size']) && verify_if_size_exists($db, $_POST['_Size'])){
                removeSize($db, $_POST['_Size']);
                header("Location: ../pages/admin.php");
                exit;
            }
            break;
        case 'Condition':
            if(isset($_POST['_Condition']) && verify_if_condition_exists($db, $_POST['_Condition'])){
                removeCondition($db, $_POST['_Condition']);
                header("Location: ../pages/admin.php");
                exit;
            }
            break;
        case 'Category':
            if(isset($_POST['_Category']) && verify_if_category_exists($db, $_POST['_Category'])){
                removeCategory($db, $_POST['_Category']);
                header("Location: ../pages/admin.php");
                exit;
            }
            break;
        case 'Item':
            if(isset($_POST['Username']) && verify_if_item_exists($db, $_POST['Username'])){
                removeItem($db, $_POST['Username']);
                header("Location: ../pages/admin.php");
                exit;
            }
            break;
        case 'User':
            if(isset($_POST['Username']) && verify_if_user_exists($db, $_POST['Username'])){
                removeUser($db, $_POST['Username']);
                header("Location: ../pages/admin.php");
                exit;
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