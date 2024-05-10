
<?php 

require_once('../database/connection.db.php');

if(isset($_POST["submit"])){
    $_Category = $_POST["_Category"];
    $_Brand = $_POST["_Brand"];
    $_Model = $_POST["_Model"];
    $_Size = $_POST["_Size"];
    $_Condition = $_POST["_Condition"];
    $_Price = $_POST["_Price"];
    $_Quantity = 1;
    $_Description = $_POST["_Description"];
    $_SellerID = $_SESSION['_Username']; // Obtenha o ID do usuário da sessão
    $_ImgURL = $_POST["_Image"];

    // Obtenha a conexão com o banco de dados
    $db = getDatabaseConnection();

    // Prepare a consulta SQL
    $stmt = $db->prepare('INSERT INTO items ( _Category, _Brand, _Model, _Size, _Condition, _Price, _Quantity, _Description, _SellerID, _ImageURL) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');

    // Execute a consulta com os valores dos campos do formulário
    $result = $stmt->execute([$_Category, $_Brand, $_Model, $_Size, $_Condition, $_Price, $_Quantity, $_Description , $_SellerID, $_ImgURL]);

    $_SESSION['itemAdded'] = true;
    header('Location: ../pages/add_item.php');
    }

?>
<?php 
function drawAddItem(PDO $db){ 
    $conditions = get_all_Conditions($db);
    $categories = get_all_Categories($db);
    $sizes = get_all_Sizes($db);
?>
    <link rel="stylesheet" href="../css/style.css">
    <section id ="additem">
        <h1>Add Item</h1>
        <form method="POST">
            <select name = "_Category" require>
                    <option value="">Select Category</option>
                    <?php foreach($categories as $category): ?>
                        <option value="<?= $category['_CategoryName'] ?>"><?= $category['_CategoryName'] ?></option>
                    <?php endforeach; ?>
            </select>
            <input type = "text" name = "_Brand" placeholder = "Brand" required>
            <input type = "text" name = "_Model" placeholder = "Model" required>
            <select name = "_Size" required>
                <option value="">Select Size</option>
                <?php foreach($sizes as $size): ?>
                    <option value="<?= $size['_SizeName'] ?>"><?= $size['_SizeName'] ?></option>
                <?php endforeach; ?>
            </select>
            <input type = "number" name = "_Price" placeholder = "Price" step="0.01" required>
            <input type = "text" name = "_Description" placeholder = "Description" required>
            <select name = "_Condition" required>
                <option value="">Select Condition</option>
                <?php foreach($conditions as $condition): ?>
                    <option value="<?= $condition['_ConditionName'] ?>"><?= $condition['_ConditionName'] ?></option>
                <?php endforeach; ?>
            </select>
            <input type = "text" name = "_Image" placeholder = "Image URL" required>
            <button type = "submit" name = "submit">Add Item</button>
        </form>
    </section>
<?php } ?>