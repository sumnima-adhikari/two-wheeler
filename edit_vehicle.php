<?php
include "includes/db.php";

// Get Vehicle ID
$wid = $_GET['id'];

// Fetch vehicle details
$sql = "SELECT * FROM wheeler WHERE wid='$wid'";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);

// Update vehicle
if(isset($_POST['update']))
{
    $wname = $_POST['wname'];
    $type = $_POST['type'];
    $displacement = $_POST['displacement'];
    $fuel = $_POST['fuel'];
    $reg_no = $_POST['reg_no'];
    $availability = $_POST['availability'];
    $price = $_POST['price'];

    $update = "UPDATE wheeler SET
                wname='$wname',
                type='$type',
                displacement='$displacement',
                fuel='$fuel',
                reg_no='$reg_no',
                availability='$availability',
                price='$price'
                WHERE wid='$wid'";

    if(mysqli_query($conn, $update))
    {
        echo "<script>
                alert('Vehicle Updated Successfully');
                window.location='vehicles.php';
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

    <title>Edit Vehicle</title>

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
        color:black;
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

<h2>Edit Vehicle</h2>

<form method="POST">

<div class="form-group">
<label>Vehicle Name</label>
<input type="text" name="wname" value="<?php echo $row['wname']; ?>" required>
</div>

<div class="form-group">
<label>Type</label>
<select name="type">

<option value="Bike" <?php if($row['type']=="Bike") echo "selected"; ?>>Bike</option>

<option value="Scooter" <?php if($row['type']=="Scooter") echo "selected"; ?>>Scooter</option>

</select>
</div>

<div class="form-group">
<label>Displacement (CC)</label>
<input type="text" name="displacement" value="<?php echo $row['displacement']; ?>" required>
</div>

<div class="form-group">
<label>Fuel Type</label>
<select name="fuel">

<option value="Petrol" <?php if($row['fuel']=="Petrol") echo "selected"; ?>>Petrol</option>

<option value="Electric" <?php if($row['fuel']=="Electric") echo "selected"; ?>>Electric</option>

</select>
</div>

<div class="form-group">
<label>Registration Number</label>
<input type="text" name="reg_no" value="<?php echo $row['reg_no']; ?>" required>
</div>

<div class="form-group">
<label>Availability</label>
<select name="availability">

<option value="Available" <?php if($row['availability']=="Available") echo "selected"; ?>>Available</option>

<option value="Booked" <?php if($row['availability']=="Booked") echo "selected"; ?>>Booked</option>

<option value="Maintenance" <?php if($row['availability']=="Maintenance") echo "selected"; ?>>Maintenance</option>

</select>
</div>

<div class="form-group">
<label>Price Per Day (Rs.)</label>
<input type="number" name="price" value="<?php echo $row['price']; ?>" required>
</div>

<input type="submit" name="update" value="Update Vehicle" class="btn">

</form>

</div>

</div>

</div>

<?php include "includes/footer.php"; ?>

</body>
</html>