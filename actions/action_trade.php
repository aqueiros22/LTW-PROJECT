<?php
declare(strict_types = 1);

session_start();

require_once('../database/items.class.php');
require_once('../database/connection.db.php');
require_once('../database/users.class.php');

$dbh = getDatabaseConnection();

$requestedItemId = $_POST['requested_item_id'];
$offeredItemId = $_POST['offered_item_id'];
$sellerId = $_POST['seller_id'];
$userId = $_SESSION['_Username'];
$requestedItemId = intval($requestedItemId);
$offeredItemId = intval($offeredItemId);
$sellerId = get_userid($dbh, $sellerId);
$sellerId = intval($sellerId);


if ($offeredItemId == 'Select an item to offer:') { ?>
        <div id="errorModal" style="display: none; position: fixed; z-index: 1; left: 0; top: 0; width: 100%; height: 100%; overflow: auto; background-color: rgb(0,0,0); background-color: rgba(0,0,0,0.4);">
        <div style="background-color: #fefefe; margin: auto; position: absolute; top: 0; left: 0; bottom: 0; right: 0; width: fit-content; height: fit-content; padding: 20px; border: 1px solid #888; display: flex; flex-direction: column; align-items: center; justify-content: center;">
            <p style="font-family: 'Bungee Spice', cursive;">You must select an item</p>
            <button style="background-color: #333; color: #fff; border: none; padding: 10px 20px; margin-top: 10px; cursor: pointer; transition: background-color 0.3s ease; height: 45px; width: 120px;" onclick="document.getElementById('errorModal').style.display='none'">OK</button>
        </div>
    </div>
    <script type="text/javascript">
        window.onload = function() {
            document.getElementById('errorModal').style.display='block';
        }
    </script>
<?php
} else {
    $result = proposeTrade($dbh, $userId, $sellerId, $offeredItemId, $requestedItemId);

    if ($result) {
        echo "Trade proposal submitted successfully.";
    } else {
        echo "Failed to submit trade proposal.";
    }
}
?>