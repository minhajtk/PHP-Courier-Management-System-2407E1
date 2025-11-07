<?php
session_start();

if (!isset($_SESSION["email"])) {
    echo "
        <script>
        alert('Please Login First');
        window.location.href='http://localhost:82/cms/frontend/login.php';
        </script>
    ";
    exit;
}

include('./top.php');
include('./connection.php');
?>

<main class="main">

  <!-- Hero Section -->
  <section id="hero" class="hero section dark-background">
    <img src="assets/img/world-dotted-map.png" alt="" class="hero-bg" data-aos="fade-in">

    <div class="container">
      <div class="row gy-4 d-flex justify-content-between">
        <div class="col-lg-6 order-2 order-lg-1 d-flex flex-column justify-content-center">
          <h2 data-aos="fade-up">Track Your Consignment</h2>
          <p data-aos="fade-up" data-aos-delay="100">
            Enter your Courier ID to track your consignment in real-time.
          </p>

          <form action="" method="get" class="form-search d-flex align-items-stretch mb-3">
            <input type="text" name="courier_id" class="form-control" placeholder="Enter Courier ID" required>
            <button type="submit" class="btn btn-primary">Search</button>
          </form>

<?php
if (isset($_GET['courier_id'])) {
    $courier_id = mysqli_real_escape_string($conn, $_GET['courier_id']);
    $sql = "SELECT c.*, u.username, u.email 
            FROM couriers c
            LEFT JOIN user_creinditionals u ON c.user_id = u.user_id
            WHERE c.courier_id = '$courier_id'";
    
    $result = mysqli_query($conn, $sql);

    if (!$result) {
        echo "<div class='alert alert-danger'>Query failed: " . mysqli_error($conn) . "</div>";
    } elseif (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);

        echo "<div class='table-responsive mt-4'>";
        echo "<table class='table table-bordered table-striped'>";
        echo "<tr><th>Courier ID</th><td>{$row['courier_id']}</td></tr>";
        echo "<tr><th>Sender Name</th><td>{$row['sender_name']} ({$row['sender_contact']})</td></tr>";
        echo "<tr><th>Receiver Name</th><td>{$row['receiver_name']} ({$row['receiver_contact']})</td></tr>";
        echo "<tr><th>Destination</th><td>{$row['destination']}</td></tr>";
        echo "<tr><th>Package Details</th><td>{$row['package_details']}</td></tr>";
        echo "<tr><th>Status</th><td><span class='badge bg-info text-dark'>{$row['status']}</span></td></tr>";
        echo "<tr><th>Dispatch Date</th><td>{$row['dispatch_date']}</td></tr>";
        echo "<tr><th>Delivery Date</th><td>{$row['delivery_date']}</td></tr>";
        echo "<tr><th>Created At</th><td>{$row['created_at']}</td></tr>";
        echo "<tr><th>Assigned Agent ID</th><td>{$row['agent_id']}</td></tr>";
        echo "<tr><th>Booked By</th><td>{$row['username']} ({$row['email']})</td></tr>";
        echo "</table></div>";
    } else {
        echo "<div class='alert alert-warning'>No record found for Courier ID: <strong>$courier_id</strong></div>";
    }
}
?>

        </div>

        <div class="col-lg-5 order-1 order-lg-2 hero-img" data-aos="zoom-out">
          <img src="assets/img/hero-img.svg" class="img-fluid mb-3 mb-lg-0" alt="">
        </div>
      </div>
    </div>
  </section>

</main>

<?php include('./bottom.php'); ?>
