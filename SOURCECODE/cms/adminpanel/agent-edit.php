<?php
session_start();
if (!isset($_SESSION["email"])){
    echo "
            <script>
            alert('Please Login First')
            window.location.href='http://localhost:80/cms/frontend/login.php'
            </script>
            ";
}

include('./connection.php');

$id = $_GET['id'];

$a_sql = "SELECT * FROM `agent` WHERE agent_id = '$id'";

$a_query = mysqli_query($conn,$a_sql);

$a_row = mysqli_fetch_array($a_query);

?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>Kaiadmin - Bootstrap 5 Admin Dashboard</title>
    <meta
      content="width=device-width, initial-scale=1.0, shrink-to-fit=no"
      name="viewport"
    />
    <link
      rel="icon"
      href="assets/img/kaiadmin/favicon.ico"
      type="image/x-icon"
    />

    <!-- Fonts and icons -->
    <script src="assets/js/plugin/webfont/webfont.min.js"></script>
    <script>
      WebFont.load({
        google: { families: ["Public Sans:300,400,500,600,700"] },
        custom: {
          families: [
            "Font Awesome 5 Solid",
            "Font Awesome 5 Regular",
            "Font Awesome 5 Brands",
            "simple-line-icons",
          ],
          urls: ["assets/css/fonts.min.css"],
        },
        active: function () {
          sessionStorage.fonts = true;
        },
      });
    </script>

    <!-- CSS Files -->
    <link rel="stylesheet" href="assets/css/bootstrap.min.css" />
    <link rel="stylesheet" href="assets/css/plugins.min.css" />
    <link rel="stylesheet" href="assets/css/kaiadmin.min.css" />

    <!-- CSS Just for demo purpose, don't include it in your project -->
    <link rel="stylesheet" href="assets/css/demo.css" />
  </head>
  <body>
    <div class="wrapper">
      <!-- Sidebar -->
      <?php include('./sidebar.php') ?>
      <!-- End Sidebar -->

      <div class="main-panel">
        <div class="main-header">
          <div class="main-header-logo">
            <!-- Logo Header -->
            <div class="logo-header" data-background-color="dark">
              <a href="index.html" class="logo">
                <img
                  src="assets/img/kaiadmin/logo_light.svg"
                  alt="navbar brand"
                  class="navbar-brand"
                  height="20"
                />
              </a>
              <div class="nav-toggle">
                <button class="btn btn-toggle toggle-sidebar">
                  <i class="gg-menu-right"></i>
                </button>
                <button class="btn btn-toggle sidenav-toggler">
                  <i class="gg-menu-left"></i>
                </button>
              </div>
              <button class="topbar-toggler more">
                <i class="gg-more-vertical-alt"></i>
              </button>
            </div>
            <!-- End Logo Header -->
          </div>
          <!-- Navbar Header -->
          <?php include('./navbar.php') ?>
          <!-- End Navbar -->
        </div>

        <div class="container">
          <div class="page-inner">
            <div
              class="d-flex align-items-left align-items-md-center flex-column flex-md-row pt-2 pb-4"
            >
              <div>
                <h3 class="fw-bold mb-3">AGENT MANAGEMENT</h3>
                <h6 class="op-7 mb-2">Manage Agent Info</h6>
              </div>
              <div class="ms-md-auto py-2 py-md-0">
                
                <a href="agent.php" class="btn btn-primary btn-round">Go Back</a>
              </div>
            </div>
            <form method="POST">
  <div class="mb-3">
    <label>Name:</label>
    <input type="text" name="agent_name" value="<?php echo "{$a_row['agent_name']}"; ?>" class="form-control" required>
  </div>
  <div class="mb-3">
    <label>Email:</label>
    <input type="email" name="email" value="<?php echo "{$a_row['email']}"; ?>" class="form-control" required>
  </div>
  <div class="mb-3">
    <label>Password:</label>
    <input type="password" name="password" value="<?php echo "{$a_row['password']}"; ?>" class="form-control" required>
  </div>
  <div class="mb-3">
    <label>City:</label>
    <input type="text" name="city" value="<?php echo "{$a_row['city']}"; ?>" class="form-control" required>
  </div>
  <div class="mb-3">
    <label>Phone Number:</label>
    <input type="text" name="phone_number" value="<?php echo "{$a_row['phone_number']}"; ?>" class="form-control" required>
  </div>
  <div class="mb-3">
    <label>Status:</label>
    <select name="status" class="form-control" required>
      <option value="Active" >Active</option>
      <option value="Inactive">Inactive</option>
    </select>
  </div>
  <button type="submit" name="submit" class="btn btn-primary">
    Update
  </button>
</form>

    <?php
   // Insert logic
if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $name = $_POST['agent_name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $city = $_POST['city'];
    $phone = $_POST['phone_number'];
    $status = $_POST['status'];

    $update = "UPDATE `agent` 
    SET `agent_name`='$name',
    `email`='$email',
    `password`='$password',
    `city`='$city',
    `phone_number`='$phone',
    `status`='$status'
 
    WHERE `agent_id`='$id'";
    $data = mysqli_query($conn, $update);

    if($data){
        echo "
        <script>
        alert('Agent Info has been Updated')
        window.location.href='http://localhost:80/cms/adminpanel/agent.php'
        </script>
        ";
    }
}
    ?>
 
            
          </div>
        </div>

        <?php
        include('./footer.php')
        ?>
      </div>

      
    </div>
    <!--   Core JS Files   -->
    <script src="assets/js/core/jquery-3.7.1.min.js"></script>
    <script src="assets/js/core/popper.min.js"></script>
    <script src="assets/js/core/bootstrap.min.js"></script>

    <!-- jQuery Scrollbar -->
    <script src="assets/js/plugin/jquery-scrollbar/jquery.scrollbar.min.js"></script>

    <!-- Chart JS -->
    <script src="assets/js/plugin/chart.js/chart.min.js"></script>

    <!-- jQuery Sparkline -->
    <script src="assets/js/plugin/jquery.sparkline/jquery.sparkline.min.js"></script>

    <!-- Chart Circle -->
    <script src="assets/js/plugin/chart-circle/circles.min.js"></script>

    <!-- Datatables -->
    <script src="assets/js/plugin/datatables/datatables.min.js"></script>

    <!-- Bootstrap Notify -->
    <script src="assets/js/plugin/bootstrap-notify/bootstrap-notify.min.js"></script>

    <!-- jQuery Vector Maps -->
    <script src="assets/js/plugin/jsvectormap/jsvectormap.min.js"></script>
    <script src="assets/js/plugin/jsvectormap/world.js"></script>

    <!-- Sweet Alert -->
    <script src="assets/js/plugin/sweetalert/sweetalert.min.js"></script>

    <!-- Kaiadmin JS -->
    <script src="assets/js/kaiadmin.min.js"></script>

    <!-- Kaiadmin DEMO methods, don't include it in your project! -->
    <script src="assets/js/setting-demo.js"></script>
    <script src="assets/js/demo.js"></script>
    <script>
      $("#lineChart").sparkline([102, 109, 120, 99, 110, 105, 115], {
        type: "line",
        height: "70",
        width: "100%",
        lineWidth: "2",
        lineColor: "#177dff",
        fillColor: "rgba(23, 125, 255, 0.14)",
      });

      $("#lineChart2").sparkline([99, 125, 122, 105, 110, 124, 115], {
        type: "line",
        height: "70",
        width: "100%",
        lineWidth: "2",
        lineColor: "#f3545d",
        fillColor: "rgba(243, 84, 93, .14)",
      });

      $("#lineChart3").sparkline([105, 103, 123, 100, 95, 105, 115], {
        type: "line",
        height: "70",
        width: "100%",
        lineWidth: "2",
        lineColor: "#ffa534",
        fillColor: "rgba(255, 165, 52, .14)",
      });
    </script>
  </body>
</html>
