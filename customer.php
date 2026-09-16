<?php
include "includes/auth.php";
include "includes/db.php";
?>

<!DOCTYPE html>
<html>

<head>
    <title>Customer Management</title>
    <link rel="stylesheet" href="dstyle.css">
    <style>
        .view-btn {
            background-color:red;
            color: white;
            padding: 6px 12px;
            text-decoration: none;
            border-radius: 4px;
            display: inline-block;
            font-weight: bold;
            font-size: 14px;
        }
        .view-btn:hover {
            background-color: #e0a800;
            color: #000;
        }
    </style>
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
// Query sorted by 'cid'
$sql = "SELECT * FROM customer ORDER BY cid DESC";
$query = mysqli_query($conn, $sql);

if(mysqli_num_rows($query) > 0)
{
    while($row = mysqli_fetch_assoc($query))
    {
?>

<tr>
    <td><?php echo htmlspecialchars($row['cid']); ?></td>
    <td><?php echo htmlspecialchars($row['cname']); ?></td>
    <td><?php echo htmlspecialchars($row['cphone']); ?></td>
    <td><?php echo htmlspecialchars($row['address']); ?></td>
    <td><?php echo htmlspecialchars($row['cemail']); ?></td>
    <td><?php echo htmlspecialchars($row['notification']); ?></td>
    <td>
       
        <a href="customer_view.php?cid=<?php echo $row['cid']; ?>" class="view-btn">
            View
        </a>
        <a href="delete_customer.php?cid=<?php echo $row['cid']; ?>" 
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