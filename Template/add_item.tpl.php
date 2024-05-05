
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

    // Obtenha a conexão com o banco de dados
    $db = getDatabaseConnection();

    // Prepare a consulta SQL
    $stmt = $db->prepare('INSERT INTO items ( _Category, _Brand, _Model, _Size, _Condition, _Price, _Quantity, _Description, _SellerID) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)');

    // Execute a consulta com os valores dos campos do formulário
    $result = $stmt->execute([$_Category, $_Brand, $_Model, $_Size, $_Condition, $_Price, $_Quantity, $_Description , $_SellerID]);

    $_SESSION['itemAdded'] = true;
    header('Location: ../pages/add_item.php');
    }

?>


<?php function drawAddItem(){ ?>
    <link rel="stylesheet" href="../css/style.css">
    <section id ="additem">
        <h1>Add Item</h1>
        <form method="POST">
            <select name = "_Category" require>
                    <option value="">Select Category</option>
                    <option value="Men's Clothing">Men's Clothing</option>
                    <option value="Women's Clothing"> Women's Clothing</option>
                    <option value="Kid's Clothing">Kid's Clothing</option>
                    <option value="Accessories">Accessories</option>
                    <option value="Shoes">Shoes</option>
                    <option value="Sportswear">Sportswear</option>
                    <option value="Summer Wear">Summer Wear</option>
                    <option value="Winter Wear">Winter Wear</option>
                    <option value="Formal Wear">Formal Wear</option>
                    <option value="Casual Wear">Casual Wear</option>
            </select>
            <input type = "text" name = "_Brand" placeholder = "Brand" required>
            <input type = "text" name = "_Model" placeholder = "Model" required>
            <input type = "text" name = "_Size" placeholder = "Size" required>
            <input type = "number" name = "_Price" placeholder = "Price" step="0.01" required>
            <input type = "text" name = "_Description" placeholder = "Description" required>
            <select name = "_Condition" required>
                <option value="">Select Condition</option>
                <option value="New">New</option>
                <option value="Used">Used</option>
                <option value="Like New">Like New</option>
                <option value="Pre-owned">Pre-owned</option>
                <option value="Vintage">Vintage</option>
                <option value="Second-hand">Second-hand</option>
                <option value="Excellent condition">Excellent condition</option>
                <option value="Good condition">Good condition</option>
                <option value="Fair condition">Fair condition</option>
                <option value="Poor condition">Poor condition</option>
            </select>
            <button type = "submit" name = "submit">Add Item</button>
        </form>
    </section>
<?php } ?>