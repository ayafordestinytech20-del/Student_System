<<<<<<< HEAD
<?php
$conn = new mysqli("sql100.infinityfree.com", "if0_41558408", "TheHacker512", "if0_41558408_XXX");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
=======
<?php
$conn = new mysqli("localhost", "root", "", "student_system");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
>>>>>>> 96cd32a7a1884142b500507ad03a52191a62cec9
?>