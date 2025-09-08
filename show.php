<?php
include 'database.php';
if($stmt = $con->query("SELECT * FROM `multiple-images`")){

echo "No of records : ".$stmt->num_rows."<br>";


while ($row = $stmt->fetch_assoc()) {
    ?>
    <img src="img/AppleLogo1.png" width="100" height="100"></td>
    <?php     
}}
?>
