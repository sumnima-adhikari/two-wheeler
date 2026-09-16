<?php
include "includes/auth.php";
include "includes/db.php";

// Check if cid exists in URL parameter
if (!isset($_GET['cid'])) {
    header("Location: customer.php");
    exit();
}

$cid = $_GET['cid'];

// Fetch customer data using prepared statements
$stmt = $conn->prepare("SELECT * FROM customer WHERE cid = ?");
$stmt->bind_param("i", $cid);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    die("Customer not found.");
}

$row = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>

<head>
    <title>View Customer Details</title>
    <link rel="stylesheet" href="dstyle.css">
    <style>
        .details-container {
            width: 600px;
            margin: 30px auto;
            background: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,.1);
        }
        .detail-row {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid #eee;
        }
        .detail-row label {
            font-weight: bold;
            color: #555;
        }
        .detail-row span {
            color: #333;
        }
        .doc-preview {
            margin-top: 15px;
        }
        .doc-preview label {
            display: block;
            font-weight: bold;
            margin-bottom: 5px;
        }
        .doc-preview img {
            max-width: 100%;
            height: auto;
            border-radius: 5px;
            border: 1px solid #ddd;
        }
        .btn-back {
            display: inline-block;
            width: 100%;
            text-align: center;
            padding: 12px;
            background: #6c757d;
            color: #fff;
            border-radius: 5px;
            text-decoration: none;
            margin-top: 20px;
            box-sizing: border-box;
        }
        .btn-back:hover {
            background: #5a6268;
        }
    </style>
</head>

<body>

<div class="container">

<?php include "includes/sidebar.php"; ?>

<div class="main">

<?php include "includes/header.php"; ?>

<div class="details-container">

    <h2>Customer Details</h2>

    <div class="detail-row">
        <label>Customer Name:</label>
        <span><?php echo htmlspecialchars($row['cname']); ?></span>
    </div>

    <div class="detail-row">
        <label>Phone:</label>
        <span><?php echo htmlspecialchars($row['cphone']); ?></span>
    </div>

    <div class="detail-row">
        <label>Address:</label>
        <span><?php echo htmlspecialchars($row['address']); ?></span>
    </div>

    <div class="detail-row">
        <label>Email:</label>
        <span><?php echo htmlspecialchars($row['cemail']); ?></span>
    </div>

    <div class="detail-row">
        <label>Gender:</label>
        <span><?php echo htmlspecialchars($row['cgender'] ?? 'N/A'); ?></span>
    </div>

    <div class="detail-row">
        <label>NID / Citizenship No.:</label>
        <span><?php echo htmlspecialchars($row['cnid'] ?? 'N/A'); ?></span>
    </div>

    <div class="detail-row">
        <label>Notification Status:</label>
        <span><?php echo htmlspecialchars($row['notification']); ?></span>
    </div>

    <!-- License document previews -->
    <?php if (!empty($row['license_front'])): ?>
    <div class="doc-preview">
        <label>License Front</label>
        <img src="../uploads/<?php echo htmlspecialchars($row['license_front']); ?>" alt="License Front">
    </div>
    <?php endif; ?>

    <?php if (!empty($row['license_back'])): ?>
    <div class="doc-preview">
        <label>License Back</label>
        <img src="../uploads/<?php echo htmlspecialchars($row['license_back']); ?>" alt="License Back">
    </div>
    <?php endif; ?>

    <a href="customer.php" class="btn-back">Back to Customers</a>

</div>

</div>

</div>

<?php include "includes/footer.php"; ?>

</body>

</html>