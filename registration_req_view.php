```php
<?php
include "includes/auth.php";
include "includes/db.php";

/* =========================
   CHECK CUSTOMER ID
========================= */

if(!isset($_GET['cid']))
{
    header("Location: registration_requests.php");
    exit();
}

$cid = (int)$_GET['cid'];

/* =========================
   APPROVE / REJECT
========================= */

if(isset($_GET['status']))
{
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

/* =========================
   GET CUSTOMER DETAILS
========================= */

$stmt = $conn->prepare(
    "SELECT cid, cname, cphone, address, cemail,
            cgender, cnid, license_front,
            license_back, registration_status
     FROM customer
     WHERE cid = ?"
);

$stmt->bind_param("i", $cid);
$stmt->execute();

$result = $stmt->get_result();

if(mysqli_num_rows($result) == 0)
{
    header("Location: registration_requests.php");
    exit();
}

$customer = mysqli_fetch_assoc($result);

$stmt->close();

?>

<!DOCTYPE html>
<html>

<head>

    <title>Registration Request Details</title>

    <link rel="stylesheet" href="dstyle.css">

    <style>

        .details-container {
            background: white;
            padding: 25px;
            margin-top: 20px;
            border-radius: 8px;
        }

        .details-container h3 {
            margin-bottom: 20px;
        }

        .details-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }

        .details-table th,
        .details-table td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: left;
        }

        .details-table th {
            width: 180px;
            background: #f5f5f5;
        }

        .status {
            font-weight: bold;
        }

        .status-pending {
            color: #f39c12;
        }

        .status-approved {
            color: #28a745;
        }

        .status-rejected {
            color: #dc3545;
        }

        .license-section {
            display: flex;
            gap: 30px;
            margin-top: 20px;
            margin-bottom: 30px;
        }

        .license-card {
            width: 45%;
            border: 1px solid #ddd;
            padding: 15px;
            border-radius: 8px;
            background: #fafafa;
        }

        .license-card h4 {
            margin-bottom: 15px;
        }

        .license-card img {
            width: 100%;
            max-height: 300px;
            object-fit: contain;
            border: 1px solid #ccc;
            background: white;
        }

        .no-image {
            padding: 50px 10px;
            text-align: center;
            color: #777;
            border: 1px dashed #bbb;
        }

        .action-buttons {
            margin-top: 20px;
        }

        .approve-btn,
        .reject-btn,
        .back-btn {
            display: inline-block;
            padding: 9px 15px;
            text-decoration: none;
            border-radius: 5px;
            font-size: 14px;
            font-weight: bold;
            margin-right: 8px;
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

        .back-btn {
            background-color: #6c757d;
            color: white;
        }

        .back-btn:hover {
            background-color: #5a6268;
        }

    </style>

</head>

<body>

<div class="container">

    <?php include "includes/sidebar.php"; ?>

    <div class="main">

        <?php include "includes/header.php"; ?>

        <div class="page-header">
            <h2>Registration Request Details</h2>
        </div>

        <div class="details-container">

            <h3>Applicant Information</h3>

            <table class="details-table">

                <tr>
                    <th>Customer ID</th>
                    <td>
                        <?php echo htmlspecialchars($customer['cid']); ?>
                    </td>
                </tr>

                <tr>
                    <th>Full Name</th>
                    <td>
                        <?php echo htmlspecialchars($customer['cname']); ?>
                    </td>
                </tr>

                <tr>
                    <th>Phone</th>
                    <td>
                        <?php echo htmlspecialchars($customer['cphone']); ?>
                    </td>
                </tr>

                <tr>
                    <th>Email</th>
                    <td>
                        <?php echo htmlspecialchars($customer['cemail']); ?>
                    </td>
                </tr>

                <tr>
                    <th>Address</th>
                    <td>
                        <?php echo htmlspecialchars($customer['address']); ?>
                    </td>
                </tr>

                <tr>
                    <th>Gender</th>
                    <td>
                        <?php echo htmlspecialchars($customer['cgender']); ?>
                    </td>
                </tr>

                <tr>
                    <th>NID</th>
                    <td>
                        <?php echo htmlspecialchars($customer['cnid']); ?>
                    </td>
                </tr>

                <tr>
                    <th>Registration Status</th>

                    <td>

                        <?php

                        if($customer['registration_status'] == "Pending")
                        {
                            echo '<span class="status status-pending">Pending</span>';
                        }
                        elseif($customer['registration_status'] == "Approved")
                        {
                            echo '<span class="status status-approved">Approved</span>';
                        }
                        else
                        {
                            echo '<span class="status status-rejected">Rejected</span>';
                        }

                        ?>

                    </td>

                </tr>

            </table>


            <h3>Driving License</h3>

            <div class="license-section">

                <!-- FRONT -->

                <div class="license-card">

                    <h4>Driving License - Front</h4>

                    <?php

                    if(!empty($customer['license_front']))
                    {
                    ?>

                        <img
                            src="<?php echo htmlspecialchars($customer['license_front']); ?>"
                            alt="Driving License Front">

                    <?php
                    }
                    else
                    {
                    ?>

                        <div class="no-image">
                            No front license image available.
                        </div>

                    <?php
                    }

                    ?>

                </div>


                <!-- BACK -->

                <div class="license-card">

                    <h4>Driving License - Back</h4>

                    <?php

                    if(!empty($customer['license_back']))
                    {
                    ?>

                        <img
                            src="<?php echo htmlspecialchars($customer['license_back']); ?>"
                            alt="Driving License Back">

                    <?php
                    }
                    else
                    {
                    ?>

                        <div class="no-image">
                            No back license image available.
                        </div>

                    <?php
                    }

                    ?>

                </div>

            </div>


            <!-- ACTION BUTTONS -->

            <div class="action-buttons">

                <?php if($customer['registration_status'] == "Pending") { ?>

                    <a
                        href="registration_request_view.php?cid=<?php echo $customer['cid']; ?>&status=Approved"
                        class="approve-btn"
                        onclick="return confirm('Approve this registration?');">
                        Approve
                    </a>

                    <a
                        href="registration_request_view.php?cid=<?php echo $customer['cid']; ?>&status=Rejected"
                        class="reject-btn"
                        onclick="return confirm('Reject this registration?');">
                        Reject
                    </a>

                <?php } ?>

                <a
                    href="registration_requests.php"
                    class="back-btn">
                    Back to Registration Requests
                </a>

            </div>

        </div>

        <?php include "includes/footer.php"; ?>

    </div>

</div>

</body>

</html>
```
