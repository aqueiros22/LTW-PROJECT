<?php 
function drawAddItem(PDO $db){ 
    $conditions = get_all_Conditions($db);
    $categories = get_all_Categories($db);
    $sizes = get_all_Sizes($db);
?>
    <link rel="stylesheet" href="../css/style.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <section id ="additem">
        <h1>Add Item</h1>
        <form class="add-item" method="POST">
            <select name = "_Category" required>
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
        <script>
            $(document).ready(function(){
                $('.add-item').on('submit', function(e){
                    e.preventDefault();
                    var form = this;
                    var formData = $(this).serialize();

                    $.ajax({
                        url: '../actions/action_addItem.php',
                        method: 'POST',
                        data: formData,
                        dataType: 'json',
                        success: function(response){
                            if(response.status === 'success') {
                                $(form)[0].reset();
                            } else {
                                var errorModal = document.createElement('div');
                                errorModal.id = 'errorModal';
                                errorModal.style.display = 'block';
                                errorModal.style.position = 'fixed';
                                errorModal.style.zIndex = '1';
                                errorModal.style.left = '0';
                                errorModal.style.top = '0';
                                errorModal.style.width = '100%';
                                errorModal.style.height = '100%';
                                errorModal.style.overflow = 'auto';
                                errorModal.style.backgroundColor = 'rgba(0,0,0,0.4)';
                                errorModal.innerHTML = `
                                    <div style="background-color: #fefefe; margin: auto; position: absolute; top: 0; left: 0; bottom: 0; right: 0; width: fit-content; height: fit-content; padding: 20px; border: 1px solid #888; display: flex; flex-direction: column; align-items: center; justify-content: center;">
                                        <p style="font-family: 'Bungee Spice', cursive;">Failed to add Item: ${response.message}</p>
                                        <button style="background-color: #333; color: #fff; border: none; padding: 10px 20px; margin-left: 10px; cursor: pointer; transition: background-color 0.3s ease; height: 45px; width: 120px;" onclick="document.getElementById('errorModal').remove()">OK</button>
                                    </div>
                                `;
                                document.body.appendChild(errorModal);
                            }
                        },
                    });
                });
            });
        </script>
    </section>
<?php } ?>