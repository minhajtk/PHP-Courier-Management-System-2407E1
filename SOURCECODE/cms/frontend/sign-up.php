<?php
include('./top.php');
?>
<main class="main">
  <div class="d-flex justify-content-center align-items-center" style="min-height: 70vh; padding: 10px;">
    <div class="card p-4 shadow" style="width: 100%; max-width: 400px;">
      <form action="" method="POST">
        <div class="mb-3">
          <label for="exampleInputUsername" class="form-label">User Name</label>
          <input type="text" class="form-control" name="username" id="exampleInputUsername">
        </div>
        <div class="mb-3">
          <label for="exampleInputEmail" class="form-label">Email address</label>
          <input type="email" class="form-control" name="email" id="exampleInputEmail">
        </div>
        <div class="mb-3">
          <label for="exampleInputPassword" class="form-label">Password</label>
          <input type="password" name="password" class="form-control" id="exampleInputPassword">
        </div>
        <button type="submit" class="btn btn-primary w-100">Create</button><br><br>
        <span>If you already have an Account <a href="login.php">Go Back</a></span>
      </form>
    </div>
  </div>
</main>

<?php
include('./connection.php');
if($_SERVER['REQUEST_METHOD'] == "POST"){
    $username = $_POST["username"];
    $password = $_POST["password"];
    $email = $_POST["email"];

    $sql = "INSERT INTO `user_creinditionals`(`username`, `email`, `password`) 
    VALUES ('$username','$email','$password')";
    $query = mysqli_query($conn,$sql);

    if($query){
        echo "
        <script>
        alert('Account Created Successfully')
        window.location.href='http://localhost:82/cms/frontend/login.php'
        </script>
        ";
    }
}
?>

<?php
include("./bottom.php");
?>
