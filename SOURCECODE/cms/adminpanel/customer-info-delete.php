<?php

include('./connection.php');

$id = $_GET['id'];

$sql = "DELETE FROM `user_creinditionals` WHERE user_id = '$id'";

$query = mysqli_query($conn,$sql);

if($query){
    echo "
    <script>
            alert('User Deleted')
            window.location.href='http://localhost:80/cms/adminpanel/Customer-info.php'
            </script>
            
    ";
}

?>