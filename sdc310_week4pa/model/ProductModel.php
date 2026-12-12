
<?php

$hostname = "localhost";
$username = "ecpi_user";
$password = "Password1";
$dbname = "sdc310_wk4pa";

$conn = mysqli_connect($hostname, $username, $password, $dbname);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

function getAllProducts($conn)
{
    $query = "SELECT * FROM products";

    return mysqli_query($conn, $query);
}

?>
