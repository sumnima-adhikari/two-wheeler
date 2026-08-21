<?php
include "includes/db.php";

if(isset($_POST['save']))
{
    $wname = $_POST['wname'];
    $type = $_POST['type'];
    $displacement = $_POST['displacement'];
    $fuel = $_POST['fuel'];
    $reg_no = $_POST['reg_no'];
    $availability = $_POST['availability'];
    $price = $_POST['price'];

    $sql = "INSERT INTO wheeler
            (wname, type, displacement, fuel, reg_no, availability, price)
            VALUES
            ('$wname','$type','$displacement','$fuel','$reg_no','$availability','$price')";

    if(mysqli_query($conn,$sql))
    {
        echo "<script>
                alert('Vehicle Added Successfully');
                window.location='vehicles.php';
              </script>";
    }
    else
    {
        echo "<script>alert('Failed to Add Vehicle');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>

    <title>Add Vehicle</title>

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

    .form-container h2{
        text-align:center;
        margin-bottom:20px;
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
        background:#198754;
        color:#fff;
        border:none;
        padding:12px 20px;
        cursor:pointer;
        border-radius:5px;
        width:100%;
        font-size:16px;
    }

    .btn:hover{
        background:#157347;
    }

    </style>

</head>

<body>

<div class="container">

<?php include "includes/sidebar.php"; ?>

<div class="main">

<?php include "includes/header.php"; ?>

<div class="form-container">

<h2>Add New Vehicle</h2>

<form method="POST">

<div class="form-group">
<label>Vehicle Name</label>
<input type="text" name="wname" required>
</div>

<div class="form-group">
<label>Type</label>
<select name="type" required>
<option value="">Select Type</option>
<option>Bike</option>
<option>Scooter</option>
</select>
</div>

<div class="form-group">
<label>Displacement (CC)</label>
<input type="text" name="displacement" required>
</div>

<div class="form-group">
<label>Fuel Type</label>
<select name="fuel" required>
<option value="">Select Fuel</option>
<option>Petrol</option>
<option>Electric</option>
</select>
</div>

<div class="form-group">
<label>Registration Number</label>
<input type="text" name="reg_no" required>
</div>

<div class="form-group">
<label>Availability</label>
<select name="availability">
<option>Available</option>
<option>Booked</option>
<option>Maintenance</option>
</select>
</div>

<div class="form-group">
<label>Price Per Day (Rs.)</label>
<input type="number" name="price" required>
</div>

<input type="submit" name="save" value="Add Vehicle" class="btn">

</form>

</div>

</div>

</div>

<?php include "includes/footer.php"; ?>

</body>
</html>