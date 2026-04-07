<?php
$conn = new mysqli("sql100.infinityfree.com", "if0_41558408", "TheHacker512", "if0_41558408_XXX");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>