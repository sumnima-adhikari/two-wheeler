<?php
include "includes/auth.php";
include "includes/db.php";
?>

<!DOCTYPE html>
<html>

<head>

    <title>Customer Management</title>

    <link rel="stylesheet" href="dstyle.css">

</head>

<body>

<div class="container">

<?php include "includes/sidebar.php"; ?>

<div class="main">

<?php include "includes/header.php"; ?>

<div class="page-header">

<h2>Customer Management</h2>

</div>

<table>

<tr>

<th>ID</th>
<th>Name</th>
<th>Phone</th>
<th>Address</th>
<th>Email</th>
<th>Notification</th>
<th>Action</th>

</tr>

<?php

$sql = "SELECT * FROM customer ORDER BY cid DESC";

$query = mysqli_query($conn,$sql);

if(mysqli_num_rows($query)>0)
{

while($row=mysqli_fetch_assoc($query))
{

?>

<tr>

<td><?php echo $row['cid']; ?></td>

<td><?php echo $row['cname']; ?></td>

<td><?php echo $row['phone']; ?></td>

<td><?php echo $row['address']; ?></td>

<td><?php echo $row['email']; ?></td>

<td><?php echo $row['notification']; ?></td>

<td>

<a href="edit_customer.php?id=<?php echo $row['cid']; ?>" class="edit-btn">
Edit
</a>

<a href="delete_customer.php?id=<?php echo $row['cid']; ?>"
class="delete-btn"
onclick="return confirm('Delete this customer?');">
Delete
</a>

</td>

</tr>

<?php

}

}
else
{

?>

<tr>

<td colspan="7">No Customers Found.</td>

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