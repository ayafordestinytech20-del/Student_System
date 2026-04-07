<<<<<<< HEAD
<?php
session_start();
include("includes/db.php");

$message = "";

if(isset($_POST['login'])){

    $user = trim($_POST['user']);
    $password = $_POST['password'];

    // ✅ CHECK EMPTY FIELDS
    if(empty($user) || empty($password)){
        $message = "Please fill in all fields!";
    }
    else{
        // ✅ PREPARED STATEMENT (SECURITY)
        $stmt = $conn->prepare("SELECT * FROM students WHERE email=? OR username=?");
        $stmt->bind_param("ss", $user, $user);
        $stmt->execute();
        $result = $stmt->get_result();

        if($result->num_rows > 0){
            $row = $result->fetch_assoc();

            // ✅ VERIFY PASSWORD
            if(password_verify($password, $row['password'])){
                $_SESSION['id'] = $row['id'];
                $_SESSION['name'] = $row['full_name'];

                header("Location: profile.php");
                exit();
            } else {
                $message = "Incorrect password!";
            }
        } else {
            $message = "Account not found!";
        }
    }
}
?>

<link rel="stylesheet" href="css/style.css">

<div class="container">
<h2>Student Login</h2>

<!-- ✅ MESSAGE -->
<?php if($message != "") echo "<p style='color:red;'>$message</p>"; ?>

<!-- <form method="POST">

<input type="text" name="user" placeholder="Email or Username" required>

<input type="password" name="password" placeholder="Password" required>

<button name="login">Login</button>

</form>

<p>Don't have an account? <a href="register.php">Register</a></p>
</div> -->
<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<form method="POST">

<div class="input-box">
    <i class="fas fa-user"></i>
    <input type="text" name="user" placeholder="Email or Username" required>
</div>

<div class="input-box">
    <i class="fas fa-lock"></i>
    <input type="password" name="password" placeholder="Password" required>
</div>

<button name="login">
    <i class="fas fa-sign-in-alt"></i> Login
</button>

</form>

=======
<?php
session_start();
include("includes/db.php");

$message = "";

if(isset($_POST['login'])){

    $user = trim($_POST['user']);
    $password = $_POST['password'];

    // ✅ CHECK EMPTY FIELDS
    if(empty($user) || empty($password)){
        $message = "Please fill in all fields!";
    }
    else{
        // ✅ PREPARED STATEMENT (SECURITY)
        $stmt = $conn->prepare("SELECT * FROM students WHERE email=? OR username=?");
        $stmt->bind_param("ss", $user, $user);
        $stmt->execute();
        $result = $stmt->get_result();

        if($result->num_rows > 0){
            $row = $result->fetch_assoc();

            // ✅ VERIFY PASSWORD
            if(password_verify($password, $row['password'])){
                $_SESSION['id'] = $row['id'];
                $_SESSION['name'] = $row['full_name'];

                header("Location: profile.php");
                exit();
            } else {
                $message = "Incorrect password!";
            }
        } else {
            $message = "Account not found!";
        }
    }
}
?>

<link rel="stylesheet" href="css/style.css">

<div class="container">
<h2>Student Login</h2>

<!-- ✅ MESSAGE -->
<?php if($message != "") echo "<p style='color:red;'>$message</p>"; ?>

<!-- <form method="POST">

<input type="text" name="user" placeholder="Email or Username" required>

<input type="password" name="password" placeholder="Password" required>

<button name="login">Login</button>

</form>

<p>Don't have an account? <a href="register.php">Register</a></p>
</div> -->
<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<form method="POST">

<div class="input-box">
    <i class="fas fa-user"></i>
    <input type="text" name="user" placeholder="Email or Username" required>
</div>

<div class="input-box">
    <i class="fas fa-lock"></i>
    <input type="password" name="password" placeholder="Password" required>
</div>

<button name="login">
    <i class="fas fa-sign-in-alt"></i> Login
</button>

</form>

>>>>>>> 96cd32a7a1884142b500507ad03a52191a62cec9
<p>Don't have an account? <a href="register.php">Register</a></p>