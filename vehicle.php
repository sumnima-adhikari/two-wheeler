<?php
include "includes/auth.php";
include "includes/db.php";
?>

<!DOCTYPE html>
<html>
<head>

    <title>Vehicle Management</title>

    <link rel="stylesheet" href="dstyle.css">

</head>

<body>

<div class="container">

<?php include "includes/sidebar.php"; ?>

<div class="main">

<?php include "includes/header.php"; ?>

<div class="page-header">

<h2>Two-Wheeler Management</h2>

<a href="add_vehicle.php" class="add-btn">+ Add Vehicle</a>

</div>

<table>

<tr>

<th>ID</th>
<th>Wheeler Name</th>
<th>Type</th>
<th>Displacement</th>
<th>Fuel</th>
<th>Registration No</th>
<th>Availability</th>
<th>Price (Rs.)</th>
<th>Action</th>

</tr>

<?php

$sql = "SELECT * FROM wheeler ORDER BY wid DESC";

$query = mysqli_query($conn,$sql);

if(mysqli_num_rows($query)>0)
{

while($row=mysqli_fetch_assoc($query))
{

?>

<tr>

<td><?php echo $row['wid']; ?></td>

<td><?php echo $row['wname']; ?></td>

<td><?php echo $row['type']; ?></td>

<td><?php echo $row['displacement']; ?></td>

<td><?php echo $row['fuel']; ?></td>

<td><?php echo $row['reg_no']; ?></td>

<td><?php echo $row['availability']; ?></td>

<td><?php echo $row['price']; ?></td>

<td>

<a href="edit_vehicle.php?id=<?php echo $row['wid']; ?>" 
class="edit-btn">Edit</a>

<a href="delete_vehicle.php?id=<?php echo $row['wid']; ?>"
class="delete-btn"
onclick="return confirm('Are you sure you want to delete this vehicle?');">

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

<td colspan="9">No Vehicles Found.</td>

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