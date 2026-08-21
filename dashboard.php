<?php

include "includes/db.php";

/* Dashboard Statistics */

$totalVehicle = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM wheeler"));

$totalCustomer = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM customer"));

$totalBooking = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM booking"));

$totalRevenue = mysqli_fetch_assoc(
mysqli_query($conn,"SELECT SUM(amount) as total FROM booking"));
?>

<!DOCTYPE html>
<html>
<head>

<title>Admin Dashboard</title>

<link rel="stylesheet" href="dstyle.css">

</head>

<body>

<div class="container">

<?php include "includes/sidebar.php"; ?>

<div class="main">

<?php include "includes/header.php"; ?>

<div class="cards">

<div class="card">
<h2><?php echo $totalVehicle; ?></h2>
<p>Total Vehicles</p>
</div>

<div class="card">
<h2><?php echo $totalBooking; ?></h2>
<p>Total Bookings</p>
</div>

<div class="card">
<h2><?php echo $totalCustomer; ?></h2>
<p>Total Customers</p>
</div>

<div class="card">
<h2>Rs.
<?php
echo $totalRevenue['total'] ?? 0;
?>
</h2>
<p>Total Revenue</p>
</div>

</div>


<div class="table-section">

<h2>Recent Bookings</h2>

<table>

<tr>

<th>Booking ID</th>
<th>Customer</th>
<th>Vehicle</th>
<th>Pickup</th>
<th>Dropoff</th>
<th>Amount</th>
<th>Status</th>

</tr>

<?php
$sql = "SELECT
booking.bid,
customer.cname,
wheeler.wname,
booking.pickup,
booking.dropoff,
booking.amount,
booking.status
FROM booking
JOIN customer ON booking.cid = customer.cid
JOIN wheeler ON booking.wid = wheeler.wid
ORDER BY booking.bid DESC
LIMIT 5";

$query = mysqli_query($conn, $sql);

while($row=mysqli_fetch_assoc($query))
{

?>

<tr>

<td><?php echo $row['bid']; ?></td>

<td><?php echo $row['cname']; ?></td>

<td><?php echo $row['wname']; ?></td>

<td><?php echo $row['pickup']; ?></td>

<td><?php echo $row['dropoff']; ?></td>

<td><?php echo $row['amount']; ?></td>

<td><?php echo $row['status']; ?></td>
</tr>

<?php
}
?>

</table>

</div>

</div>

</div>

<?php include "includes/footer.php"; ?>
</body>

</html>