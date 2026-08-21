<?php
include "includes/auth.php";
include "includes/db.php";

// Check if ID is received
if(isset($_GET['id']))
{
    $wid = $_GET['id'];

    // Delete vehicle
    $sql = "DELETE FROM wheeler WHERE wid='$wid'";

    if(mysqli_query($conn, $sql))
    {
        echo "<script>
                alert('Vehicle deleted successfully.');
                window.location='vehicles.php';
              </script>";
    }
    else
    {
        echo "<script>
                alert('Failed to delete vehicle.');
                window.location='vehicles.php';
              </script>";
    }
}
else
{
    echo "<script>
            alert('Invalid Request.');
            window.location='vehicles.php';
          </script>";
}
?>