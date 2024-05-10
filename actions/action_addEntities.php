<?php

require_once('../database/connection.db.php');
require_once('../database/Size.class.php');
require_once('../database/Category.class.php');
require_once('../database/Items.class.php');
require_once('../database/Condition.class.php');
require_once('../database/users.class.php');


$db = getDatabaseConnection();


if (isset($_POST['Select']) && isset($_POST['Username'])) {
    $select = $_POST['Select'];
    $username = $_POST['Username'];

        switch ($select) {
            case 'Admin':
                promoteToAdmin($db, $username);
            case 'Size':
                if(verify_if_size_exists($db, $username)){
                    header("Location: ../pages/admin.php");
                    exit;
                }
                addSize($db, $username);
                break;
            case 'Condition':
                if(verify_if_condition_exists($db, $username)){
                    header("Location: ../pages/admin.php");
                    exit;
                }
                addCondition($db, $username);
                break;
            case 'Category':
                if(verify_if_category_exists($db, $username)){
                    header("Location: ../pages/admin.php");
                    exit;
                }
                addCategory($db, $username);
                break;
            default:
                header("Location: ../pages/admin.php");
                exit;
        }

        header("Location: ../pages/admin.php");
        exit;
    } 

?>