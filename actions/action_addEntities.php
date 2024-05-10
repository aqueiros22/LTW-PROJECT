<?php

require_once('../database/connection.db.php');
require_once('../database/Size.class.php');
require_once('../database/Category.class.php');
require_once('../database/Items.class.php');
require_once('../database/Condition.class.php');
require_once('../database/users.class.php');


$db = getDatabaseConnection();


    if (isset($_POST['Select']) && isset($_POST['Name'])) {
        $select = $_POST['Select'];
        $name = $_POST['Name'];

        switch ($select) {
            case 'Admin':
                if (isset($_POST['UserId'])) {
                    $userId = (int)$_POST['UserId'];
                    promoteToAdmin($db, $userId);
                } else {
                    header("Location: add_entities.php?error=missing_user_id");
                    exit;
                }
                break;
            case 'Size':
                if(verify_if_size_exists($db, $name)){
                    header("Location: ../pages/admin.php");
                    exit;
                }
                addSize($db, $name);
                break;
            case 'Condition':
                if(verify_if_condition_exists($db, $name)){
                    header("Location: ../pages/admin.php");
                    exit;
                }
                addCondition($db, $name);
                break;
            case 'Category':
                if(verify_if_category_exists($db, $name)){
                    header("Location: ../pages/admin.php");
                    exit;
                }
                addCategory($db, $name);
                break;
            default:
                header("Location: ../pages/admin.php");
                exit;
        }

        header("Location: ../pages/admin.php");
        exit;
    } 

?>