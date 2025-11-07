<?php
$id = $_GET['id'];

include('./connection.php');

$sql = "DELETE FROM `couriers` WHERE courier_id = '$id'";

$query = mysqli_query($conn,$sql);

if($query){
    echo "
    <script>
    alert('Courier has been Deleted')
    window.location.href='http://localhost:82/cms/adminpanel/courier_display.php'
    </script>
    ";
}

?>