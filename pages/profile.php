<?php
  declare(strict_types = 1);
  
  session_start();
  
  require_once('../database/connection.db.php');
  require_once('../database/items.class.php');
  require_once('../Template/common.tpl.php');
  require_once('../Template/item.tpl.php');

  $dbh = getDatabaseConnection();
  $_UserID = $_SESSION['_Username'];
  
  profile_Header();
  drawEditProfileForm($dbh, $_UserID);
  drawFooter();

if ($_SESSION['error']): ?>
    <div id="errorModal" style="display: none; position: fixed; z-index: 1; left: 0; top: 0; width: 100%; height: 100%; overflow: auto; background-color: rgb(0,0,0); background-color: rgba(0,0,0,0.4);">
        <div style="background-color: #fefefe; margin: auto; position: absolute; top: 0; left: 0; bottom: 0; right: 0; width: fit-content; height: fit-content; padding: 20px; border: 1px solid #888; display: flex; flex-direction: column; align-items: center; justify-content: center;">
            <p style="font-family: 'Bungee Spice', cursive;">Password incorrect</p>
            <button style="background-color: #333; color: #fff; border: none; padding: 10px 20px; margin-top: 10px; cursor: pointer; transition: background-color 0.3s ease; height: 45px; width: 120px;" onclick="document.getElementById('errorModal').style.display='none'">OK</button>
        </div>
    </div>
    <script type="text/javascript">
        window.onload = function() {
            document.getElementById('errorModal').style.display='block';
        }
    </script>
    <?php unset($_SESSION['error']); ?>
<?php endif; ?>