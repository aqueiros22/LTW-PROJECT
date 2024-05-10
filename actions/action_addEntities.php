<?php

sesstion_start();

require_once('../database/connection.db.php');
require_once('../database/Size.class.php');
require_once('../database/Category.class.php');
require_once('../database/Items.class.php');
require_once('../database/Condition.class.php');



$db = getDatabaseConnection();

$option = $_POST['option'];
if($option == 'size'){
    $size = $_POST['size'];
    addSize($db, $size);
    header('Location: ../pages/admin.php');
}
else if($option == 'category'){
    $category = $_POST['category'];
    addCategory($db, $category);
    header('Location: ../pages/admin.php');
}
else if($option == 'condition'){
    $condition = $_POST['condition'];
    addCondition($db, $condition);
    header('Location: ../pages/admin.php');
}
else{
    header('Location: ../pages/admin.php');
}

?>