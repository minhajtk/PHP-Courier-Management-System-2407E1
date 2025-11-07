<?php
session_start();

session_unset();

session_destroy();

header("Location:http://localhost:82/cms/frontend/login.php");

?>