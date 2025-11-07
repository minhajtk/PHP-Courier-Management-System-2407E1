<?php

include('./connection.php');

$id = $_GET['id'];

$sql = "DELETE FROM `agent` WHERE agent_id = '$id'";

$query = mysqli_query($conn,$sql);

if($query){
    echo "
    <script>
            alert('Agent Deleted')
            window.location.href='http://localhost:80/cms/adminpanel/agent.php'
            </script>
            
    ";
}

?>