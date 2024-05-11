<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" type="text/css" href="../css/style.css">
</head>
<body>
<?php function drawAddEntities($db) {
        $conditions = get_all_Conditions($db);
        $categories = get_all_Categories($db);
        $sizes = get_all_Sizes($db);?>
        
<form action="../actions/action_addEntities.php" method="post" class="add-entities">
<div>
    <label for="Select">Select:</label>
    <select name="Select" id="Select" onchange="handleSelectChange(this)">
        <option value="Category">Add Category</option>
        <option value="Condition">Add Condition</option>
        <option value="Size">Add Size</option>
        <option value="Admin">Add Admin</option>
    </select>
</div>
<div id="NameDiv">
    <label for="Name">Name:</label>
    <input type="text" name="Name" id="Name">
</div>
<div id="UsernameDiv" style="display: none;">
    <label for="Username">Username:</label>
    <input type="text" name="Username" id="Username">
</div>
<button type="submit" id="addEntitiesbutton">Add</button>
</form>
<script>
function handleSelectChange(selectElement) {
    var nameDiv = document.getElementById('NameDiv');
    var usernameDiv = document.getElementById('UsernameDiv');
    if (selectElement.value === 'Admin') {
        nameDiv.style.display = 'none';
        usernameDiv.style.display = 'block';
    } else {
        nameDiv.style.display = 'block';
        usernameDiv.style.display = 'none';
    }
}
</script>
<?php } ?>








<?php function drawRemoveEntities($db) {
    $conditions = get_all_Conditions($db);
    $categories = get_all_Categories($db);
    $sizes = get_all_Sizes($db);?>
<form action="../actions/action_removeEntities.php" method="post" class="remove-entities">
<div>
    <label for="Select">Select:</label>
    <select name="Select" id="Select" onchange="handleRemoveSelectChange(this)">
        <option value="option">Select Choice</option>
        <option value="Admin">Remove Admin</option>
        <option value="Category">Remove Category</option>
        <option value="Condition">Remove Condition</option>
        <option value="Size">Remove Size</option>
        <option value="User">Remove User</option>
        </select>
</div>
<div id="RemoveCategory" style="display: none;">
    <label for="_Category">Category:</label>
    <select name="_Category">
        <option value="">Select Category</option>
        <?php foreach($categories as $category): ?>
            <option value="<?= $category['_CategoryName'] ?>"><?= $category['_CategoryName'] ?></option>
        <?php endforeach; ?>
    </select>
</div>
<div id="RemoveCondition" style="display: none;">
    <label for="_Condition">Condition:</label>
    <select name="_Condition">
        <option value="">Select Condition</option>
        <?php foreach($conditions as $condition): ?>
            <option value="<?= $condition['_ConditionName'] ?>"><?= $condition['_ConditionName'] ?></option>
        <?php endforeach; ?>
    </select>       
</div>
<div id="RemoveSize" style="display: none;">
    <label for="_Size">Size:</label>
    <select name="_Size">
        <option value="">Select Size</option>
        <?php foreach($sizes as $size): ?>
            <option value="<?= $size['_SizeName'] ?>"><?= $size['_SizeName'] ?></option>
        <?php endforeach; ?>
    </select>
</div>
<div id="RemoveUsernameDiv" style="display: none;">
    <label for="Username">Username:</label>
    <input type="text" name="Username" id="Username">
</div>
<button type="submit"  id="removeEntitiesbutton">Remove</button>
</form>
<script>
function handleRemoveSelectChange(selectElement) {
    var categoryDiv = document.getElementById('RemoveCategory');
    var conditionDiv = document.getElementById('RemoveCondition');
    var sizeDiv = document.getElementById('RemoveSize');
    var usernameDiv = document.getElementById('RemoveUsernameDiv');
    categoryDiv.style.display = 'none';
    conditionDiv.style.display = 'none';
    sizeDiv.style.display = 'none';
    usernameDiv.style.display = 'none';
    if (selectElement.value === 'Admin' || selectElement.value === 'User') {
        usernameDiv.style.display = 'block';
    } else if (selectElement.value === 'Category') {
        categoryDiv.style.display = 'block';
    } else if (selectElement.value === 'Condition') {
        conditionDiv.style.display = 'block';
    } else if (selectElement.value === 'Size') {
        sizeDiv.style.display = 'block';
    }
}
</script>
<?php } ?>
</body>
</html>