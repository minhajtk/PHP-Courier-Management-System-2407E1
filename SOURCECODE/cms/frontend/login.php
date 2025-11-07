<?php
session_start();
include('./top.php');
?>

<main class="main">
  <div class="d-flex justify-content-center align-items-center" style="min-height: 70vh; padding: 10px;">
    <div class="card p-4 shadow" style="width: 100%; max-width: 400px;">
      <form action="" method="POST">
        <div class="mb-3">
          <label for="exampleInputEmail1" class="form-label">Email address</label>
          <input type="email" class="form-control" name="email" id="exampleInputEmail1" aria-describedby="emailHelp">
        </div>
        <div class="mb-3">
          <label for="exampleInputPassword1" class="form-label">Password</label>
          <input type="password" name="password" class="form-control" id="exampleInputPassword1">
        </div>
        <button type="submit" class="btn btn-primary w-100">Login</button><br><br>
        <span>If you don't have an Account <a href="sign-up.php">Create One</a></span>
      </form>
    </div>
  </div>

  <?php
  include('./connection.php');
  if($_SERVER['REQUEST_METHOD'] == "POST"){
    $email = $_POST["email"];
    $password = $_POST["password"];

    $sql = "SELECT * FROM `user_creinditionals` WHERE email = '$email'";
    $query = mysqli_query($conn,$sql);
    $data = mysqli_fetch_assoc($query);

    $role = $data["role_id"];
    if($role == 1){
      $_SESSION['email'] = $email;
      $_SESSION['user_id'] = $data['user_id']; // ✅ This is critical

      echo "
            <script>
            alert('Login Successful')
            window.location.href='http://localhost:82/cms/adminpanel/index.php'
            </script>
            ";
    }
    else if ($role == 2){
      $_SESSION['email'] = $email;
      echo "
            <script>
            alert('Login Successful')
            window.location.href='http://localhost:82/cms/Customer/index.php'
            </script>
            ";
    }
    else if ($role == 3){
      $_SESSION['email'] = $email;
      echo "
            <script>
            alert('Login Successful')
            window.location.href='http://localhost:82/cms/agentpanel/index.php'
            </script>
            ";
    }
  }
  ?>
</main>

<?php
include('./bottom.php');
?>
