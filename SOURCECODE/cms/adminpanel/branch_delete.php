<?php

include('./connection.php');

$id = $_GET['id'];

$sql = "DELETE FROM `branch` WHERE branch_id = '$id'";

$query = mysqli_query($conn,$sql);

if($query){
    echo "
    <script>
            alert('Branch Deleted')
            window.location.href='http://localhost:80/cms/adminpanel/branch_display.php'
            </script>
            
    ";
}

?>