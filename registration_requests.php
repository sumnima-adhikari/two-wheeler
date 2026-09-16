<?php
include "includes/auth.php";
include "includes/db.php";

/* =========================
   APPROVE / REJECT REQUEST
========================= */

if(isset($_GET['id']) && isset($_GET['status']))
{
    $cid = (int)$_GET['id'];
    $status = $_GET['status'];

    if($status == "Approved" || $status == "Rejected")
    {
        $stmt = $conn->prepare(
            "UPDATE customer 
             SET registration_status = ? 
             WHERE cid = ?"
        );

        $stmt->bind_param("si", $status, $cid);
        $stmt->execute();

        $stmt->close();

        header("Location: registration_requests.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Registration Requests</title>
    <link rel="stylesheet" href="dstyle.css">

    <style>
        .approve-btn,
        .reject-btn,
        .view-btn {
            display: inline-block;
            padding: 6px 10px;
            text-decoration: none;
            border-radius: 4px;
            font-size: 13px;
            font-weight: bold;
            margin: 2px;
        }

        .approve-btn {
            background-color: #28a745;
            color: white;
        }

        .approve-btn:hover {
            background-color: #218838;
        }

        .reject-btn {
            background-color: #dc3545;
            color: white;
        }

        .reject-btn:hover {
            background-color: #c82333;
        }

        .view-btn {
            background-color: #007bff;
            color: white;
        }

        .view-btn:hover {
            background-color: #0069d9;
        }

        .status-pending {
            color: #f39c12;
            font-weight: bold;
        }
    </style>
</head>

<body>

<div class="container">

<?php include "includes/sidebar.php"; ?>

<div class="main">

<?php include "includes/header.php"; ?>

<div class="page-header">
    <h2>Registration Requests</h2>
</div>

<table>

<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Phone</th>
    <th>Email</th>
    <th>Gender</th>
    <th>NID</th>
    <th>Status</th>
    <th>Action</th>
</tr>

<?php

$sql = "SELECT cid, cname, cphone, cemail, cgender, cnid,
               registration_status
        FROM customer
        WHERE registration_status = 'Pending'
        ORDER BY cid DESC";

$query = mysqli_query($conn, $sql);

if(mysqli_num_rows($query) > 0)
{
    while($row = mysqli_fetch_assoc($query))
    {
?>

<tr>

    <td>
        <?php echo htmlspecialchars($row['cid']); ?>
    </td>

    <td>
        <?php echo htmlspecialchars($row['cname']); ?>
    </td>

    <td>
        <?php echo htmlspecialchars($row['cphone']); ?>
    </td>

    <td>
        <?php echo htmlspecialchars($row['cemail']); ?>
    </td>

    <td>
        <?php echo htmlspecialchars($row['cgender']); ?>
    </td>

    <td>
        <?php echo htmlspecialchars($row['cnid']); ?>
    </td>

    <td class="status-pending">
        <?php echo htmlspecialchars($row['registration_status']); ?>
    </td>

    <td>

        <a href="registration_request_view.php?cid=<?php echo $row['cid']; ?>"
           class="view-btn">
            View
        </a>

        <a href="registration_requests.php?id=<?php echo $row['cid']; ?>&status=Approved"
           class="approve-btn"
           onclick="return confirm('Approve this registration?');">
            Approve
        </a>

        <a href="registration_requests.php?id=<?php echo $row['cid']; ?>&status=Rejected"
           class="reject-btn"
           onclick="return confirm('Reject this registration?');">
            Reject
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
    <td colspan="8">
        No Pending Registration Requests.
    </td>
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