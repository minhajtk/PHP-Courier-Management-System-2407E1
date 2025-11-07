<?php
include('./connection.php');
?>

<!DOCTYPE html>
<html>
<head>
    <title>Printable Report</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        .report { margin-bottom: 20px; border: 1px solid #ccc; padding: 10px; }
        .report h3 { margin: 0 0 10px; }
    </style>
</head>
<body onload="window.print()">

<h1>Courier Reports</h1>

<?php
$sql = "
SELECT 
    c.courier_id,
    c.destination,
    c.status,
    c.dispatch_date
FROM reports r
JOIN couriers c ON r.courier_id = c.courier_id
";

$query = mysqli_query($conn, $sql);

while($data = mysqli_fetch_assoc($query)) {
    echo "
    <div class='report'>
        <h3>Courier ID: {$data['courier_id']}</h3>
        <p><strong>Destination:</strong> {$data['destination']}</p>
        <p><strong>Status:</strong> {$data['status']}</p>
        <p><strong>Dispatch Date:</strong> {$data['dispatch_date']}</p>
    </div>
    ";
}
?>

</body>
</html>
