<?php

include "includes/auth.php";
include "includes/db.php";


/* =========================
   CONFIRM / REJECT BOOKING
========================= */

if(isset($_GET['id']) && isset($_GET['status']))
{
    $bid = (int)$_GET['id'];
    $status = $_GET['status'];

    if($status == 'Confirmed' || $status == 'Rejected')
    {

        /* Update booking status */

        $sql = "UPDATE booking SET status = ? WHERE bid = ?";

        $stmt = mysqli_prepare($conn, $sql);

        mysqli_stmt_bind_param($stmt, "si", $status, $bid);

        mysqli_stmt_execute($stmt);

        mysqli_stmt_close($stmt);


        /* If booking is confirmed, mark vehicle as booked */

        if($status == 'Confirmed')
        {

            $vehicle_sql = "
                UPDATE wheeler
                SET availability = 'Booked'
                WHERE wid = (
                    SELECT wid
                    FROM booking
                    WHERE bid = ?
                )
            ";

            $vehicle_stmt = mysqli_prepare($conn, $vehicle_sql);

            mysqli_stmt_bind_param($vehicle_stmt, "i", $bid);

            mysqli_stmt_execute($vehicle_stmt);

            mysqli_stmt_close($vehicle_stmt);
        }
    }

    header("Location: bookings.php");
    exit();
}

?>

<!DOCTYPE html>
<html>

<head>

    <title>Booking Management</title>

    <link rel="stylesheet" href="dstyle.css">

</head>

<body>

<div class="container">

<?php include "includes/sidebar.php"; ?>

<div class="main">

<?php include "includes/header.php"; ?>


<div class="page-header">

    <h2>Booking Management</h2>

</div>


<table>

<tr>

<th>ID</th>
<th>Customer</th>
<th>Vehicle</th>
<th>Pickup</th>
<th>Dropoff</th>
<th>Amount (Rs.)</th>
<th>Status</th>
<th>Booked At</th>
<th>Receipt No.</th>
<th class="action-column">Action</th>

</tr>


<?php

$sql = "
    SELECT 
        booking.bid,
        customer.cname,
        wheeler.wname,
        booking.pickup,
        booking.dropoff,
        booking.amount,
        booking.status,
        booking.booked_at,
        booking.receipt_no

    FROM booking

    LEFT JOIN customer 
    ON booking.cid = customer.cid

    LEFT JOIN wheeler 
    ON booking.wid = wheeler.wid

    ORDER BY booking.bid DESC
";

$query = mysqli_query($conn, $sql);


if(mysqli_num_rows($query) > 0)
{

    while($row = mysqli_fetch_assoc($query))
    {

?>

<tr>

<td>
<?php echo $row['bid']; ?>
</td>


<td>
<?php echo htmlspecialchars($row['cname'] ?? 'N/A'); ?>
</td>


<td>
<?php echo htmlspecialchars($row['wname'] ?? 'N/A'); ?>
</td>


<td>
<?php echo htmlspecialchars($row['pickup']); ?>
</td>


<td>
<?php echo htmlspecialchars($row['dropoff']); ?>
</td>


<td>
<?php echo htmlspecialchars($row['amount']); ?>
</td>


<td>

<?php echo htmlspecialchars($row['status']); ?>

</td>


<td>
<?php echo htmlspecialchars($row['booked_at']); ?>
</td>


<td>
<?php echo htmlspecialchars($row['receipt_no']); ?>
</td>


<td class="action-cell">
<?php
if($row['status'] != 'Confirmed' && $row['status'] != 'Rejected')
{
?>
    <div class="action-btn-group">
        <a href="bookings.php?id=<?php echo $row['bid']; ?>&status=Confirmed" class="edit-btn">
            Confirm
        </a>
        <a href="bookings.php?id=<?php echo $row['bid']; ?>&status=Rejected" class="delete-btn" onclick="return confirm('Are you sure you want to reject this booking?');">
            Reject
        </a>
    </div>
<?php
}
else
{
    echo htmlspecialchars($row['status']);
}
?>
</td>

</tr>

<?php

    }

}

else

{

?>

<tr>

<td colspan="10">No Bookings Found.</td>

</tr>

<?php

}

?>

</table>


<?php include "includes/footer.php"; ?>

</div>

</div>

</body>

</html>