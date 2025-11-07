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
                <h3 class="fw-bold mb-3">Courier Management</h3>
                
              </div>
              <div class="ms-md-auto py-2 py-md-0">
                
                <a href="courier_add.php" class="btn btn-primary btn-round">Add Courier</a>
              </div>
            </div>
            
            <form method="post" action="">
    <div class="mb-3">
      <label class="form-label">Sender Name</label>
      <input type="text" class="form-control" name="sender_name" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Sender Contact Info</label>
      <input type="text" class="form-control" name="sender_contact" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Sender Email</label>
      <input type="email" class="form-control" name="sender_email" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Receiver Name</label>
      <input type="text" class="form-control" name="receiver_name" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Receiver Contact Info</label>
      <input type="text" class="form-control" name="receiver_contact" required>
    </div>

    <div class="mb-3">
      <label class="form-label">City Name</label>
      <input type="text" class="form-control" name="destination" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Package Details</label>
      <textarea class="form-control" name="package_details" rows="3"></textarea>
    </div>

    <div class="mb-3">
      <label class="form-label">Status</label>
      <select class="form-select" name="status">
        <option value="Pending">Pending</option>
        <option value="In Transit">In Transit</option>
        <option value="Delivered">Delivered</option>
      </select>
    </div>

    <div class="mb-3">
      <label class="form-label">Dispatch Date</label>
      <input type="date" class="form-control" name="dispatch_date" id="dispatchDate" required>

    </div>

    <div class="mb-3">
      <label class="form-label">Delivery Date</label>
      <input type="date" class="form-control" name="delivery_date" id="deliveryDate">
    </div>

    <div class="mb-3">
      <label class="form-label">Agent Assigned</label>
      <select name="agent_id" class="form-select" required>
        <option value="">Choose Agent...</option>
        <?php
        $agent_sql = "SELECT * FROM `agent`";
        $agent_query = mysqli_query($conn, $agent_sql);
        while ($agent_data = mysqli_fetch_assoc($agent_query)) {
            echo "<option value='{$agent_data['agent_id']}'>{$agent_data['agent_name']}</option>";
        }
        ?>
      </select>
    </div>

    <button type="submit" class="btn btn-primary">Create Courier</button>
  </form>

<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Fetch form data
    $sender_name = $_POST['sender_name'];
    $sender_contact = $_POST['sender_contact'];
    $sender_email = $_POST['sender_email'];
    $receiver_name = $_POST['receiver_name'];
    $receiver_contact = $_POST['receiver_contact'];
    $destination = $_POST['destination'];
    $package_details = $_POST['package_details'];
    $status = $_POST['status'];
    $dispatch_date = $_POST['dispatch_date'];
    $delivery_date = $_POST['delivery_date'];
    $agent_id = $_POST['agent_id'];

    // Insert query
    $query = "INSERT INTO couriers (
        sender_name, sender_contact, sender_email, receiver_name, receiver_contact,
        destination, package_details, status, dispatch_date, delivery_date, agent_id
    ) VALUES (
        '$sender_name', '$sender_contact', '$sender_email', '$receiver_name', '$receiver_contact',
        '$destination', '$package_details', '$status', '$dispatch_date', '$delivery_date', '$agent_id'
    )";

    if (mysqli_query($conn, $query)) {
        $courier_id = mysqli_insert_id($conn);

        // Send confirmation email
        if (filter_var($sender_email, FILTER_VALIDATE_EMAIL)) {
          $subject = "Courier Confirmation - ID #$courier_id";

          // Use HTML for nicer formatting
          $message = "
          <html>
          <head>
            <title>Courier Confirmation</title>
          </head>
          <body>
            <p>Dear $sender_name,</p>
            <p>Your courier has been successfully <strong>created</strong>.</p>
            <p><strong>Courier Details:</strong></p>
            <ul>
              <li><strong>Courier ID:</strong> $courier_id</li>
              <li><strong>Status:</strong> $status</li>
              <li><strong>Destination:</strong> $destination</li>
              <li><strong>Dispatch Date:</strong> $dispatch_date</li>
            </ul>
            <p>You can track your courier using the ID on our website.</p>
            <p>Thank you,<br>Courier Management System</p>
          </body>
          </html>
          ";
          
          // Headers for sending HTML email
          $headers = "MIME-Version: 1.0" . "\r\n";
          $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
          $headers .= "From: Courier Management <no-reply@yourdomain.com>" . "\r\n";
          
          // Send mail
          if (mail($sender_email, $subject, $message, $headers)) {
              echo "<script>alert('Courier added and email sent successfully!'); window.location.href='courier_display.php';</script>";
          } else {
              echo "<script>alert('Courier added, but email failed to send.'); window.location.href='courier_display.php';</script>";
          }
          
    } else {
        echo "<script>alert('Failed to add courier.');</script>";
    }}
}
?>
          </div>
        </div>

        <?php
        include('./footer.php')
        ?>
      </div>

      
    </div>

    <script>
  document.addEventListener("DOMContentLoaded", function () {
    const today = new Date().toISOString().split('T')[0];
    document.getElementById("dispatchDate").setAttribute("min", today);
    document.getElementById("deliveryDate").setAttribute("min", today);
  });
</script>
<script>
  document.getElementById("dispatchDate").addEventListener("change", function () {
    const dispatchDate = this.value;
    document.getElementById("deliveryDate").setAttribute("min", dispatchDate);
  });
</script>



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
