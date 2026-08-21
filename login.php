<?php
session_start();
include "includes/db.php";
$error = "";


if(isset($_POST['login']))
{
    $phone = $_POST['phone'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM admin
            WHERE phone='$phone'
            AND password='$password'";

    $result = mysqli_query($conn,$sql);

    if(mysqli_num_rows($result)==1)
    {
        $row = mysqli_fetch_assoc($result);

        $_SESSION['admin_id'] = $row['id'];
        $_SESSION['admin_name'] = $row['name'];

        header("Location:dashboard.php");
        exit();
    }
    else
    {
        $error = "Invalid phone or password";
    }
}
?>

<!DOCTYPE html>
<html>
<head>

    <title>Admin Login</title>

    <link rel="stylesheet" href="login.css">

</head>

<body>

<div class="login-box">

    <h2>MotoLet</h2>

    <p>Admin Login</p>

    <?php
    if($error!="")
    {
        echo "<div class='error'>$error</div>";
    }
    ?>

    <form method="POST"> 

        <div class="input-group">

            <label>Phone Number</label>

            <input
                type="text"
                name="phone"
                placeholder="Enter phone number"
                required>

        </div>

        <div class="input-group">

            <label>Password</label>

            <input
                type="password"
                name="password"
                placeholder="Enter password"
                required>

        </div>

        <input
            type="submit"
            name="login"
            value="Login"
            class="btn">

    </form>

    <div class="footer">

        MotoLet Admin Panel

    </div>

</div>

</body>
</html>