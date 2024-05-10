<?php declare (strict_types = 1); ?>


<?php function drawAddEntities() {?>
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
<div id="UserIdDiv" style="display: none;">
    <label for="UserId">User ID:</label>
    <input type="text" name="UserId" id="UserId">
</div>
<button type="submit">Add</button>
</form>
<script>
function handleSelectChange(selectElement) {
    var nameDiv = document.getElementById('NameDiv');
    var userIdDiv = document.getElementById('UserIdDiv');
    if (selectElement.value === 'Admin') {
        nameDiv.style.display = 'none';
        userIdDiv.style.display = 'block';
    } else {
        nameDiv.style.display = 'block';
        userIdDiv.style.display = 'none';
    }
}
</script>
<?php } ?>
