<?php

$conn = mysqli_connect("localhost", "bhuser", "yourpassword", "pms");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

?>