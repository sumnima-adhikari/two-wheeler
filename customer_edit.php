<?php
include "includes/auth.php";
include "includes/db.php";

// Check if ID exists
if(!isset($_GET['id']))
{
    header("Location: customer.php");
    exit();
}

$cid = $_GET['id'];

// Fetch customer data
$sql = "SELECT * FROM customer WHERE cid='$cid'";
$query = mysqli_query($conn, $sql);

if(mysqli_num_rows($query) == 0)
{
    die("Customer not found.");
}

$row = mysqli_fetch_assoc($query);

// Update customer
if(isset($_POST['update']))
{
    $cname = $_POST['cname'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $notification = $_POST['notification'];

    $update = "UPDATE customer SET
                cname='$cname',
                phone='$phone',
                address='$address',
                email='$email',
                password='$password',
                notification='$notification'
                WHERE cid='$cid'";

    if(mysqli_query($conn, $update))
    {
        echo "<script>
                alert('Customer Updated Successfully');
                window.location='customer.php';
              </script>";
    }
    else
    {
        echo "<script>alert('Update Failed');</script>";
    }
}
?>

<!DOCTYPE html>
<html>

<head>

<title>Edit Customer</title>

<link rel="stylesheet" href="dstyle.css">

<style>

.form-container{
    width:600px;
    margin:30px auto;
    background:#fff;
    padding:30px;
    border-radius:10px;
    box-shadow:0 2px 10px rgba(0,0,0,.1);
}

.form-group{
    margin-bottom:15px;
}

.form-group label{
    display:block;
    margin-bottom:5px;
    font-weight:bold;
}

.form-group input,
.form-group select{
    width:100%;
    padding:10px;
    border:1px solid #ccc;
    border-radius:5px;
}

.btn{
    width:100%;
    padding:12px;
    background:#ffc107;
    color:#000;
    border:none;
    border-radius:5px;
    cursor:pointer;
    font-size:16px;
}

.btn:hover{
    background:#e0a800;
}

</style>

</head>

<body>

<div class="container">

<?php include "includes/sidebar.php"; ?>

<div class="main">

<?php include "includes/header.php"; ?>

<div class="form-container">

<h2>Edit Customer</h2>

<form method="POST">

<div class="form-group">
<label>Customer Name</label>
<input type="text" name="cname" value="<?php echo $row['cname']; ?>" required>
</div>

<div class="form-group">
<label>Phone</label>
<input type="text" name="phone" value="<?php echo $row['phone']; ?>" required>
</div>

<div class="form-group">
<label>Address</label>
<input type="text" name="address" value="<?php echo $row['address']; ?>" required>
</div>

<div class="form-group">
<label>Email</label>
<input type="email" name="email" value="<?php echo $row['email']; ?>" required>
</div>

<div class="form-group">
<label>Password</label>
<input type="text" name="password" value="<?php echo $row['password']; ?>" required>
</div>

<div class="form-group">
<label>Notification</label>
<select name="notification">

<option value="Enabled" <?php if($row['notification']=="Enabled") echo "selected"; ?>>
Enabled
</option>

<option value="Disabled" <?php if($row['notification']=="Disabled") echo "selected"; ?>>
Disabled
</option>

</select>
</div>

<input type="submit" name="update" value="Update Customer" class="btn">

</form>

</div>

</div>

</div>

<?php include "includes/footer.php"; ?>

</body>

</html>