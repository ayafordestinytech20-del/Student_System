<<<<<<< HEAD
<?php
include("includes/db.php");

$message = "";

if(isset($_POST['register'])){

    $name = trim($_POST['name']);
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $gender = $_POST['gender'];
    $dob = $_POST['dob'];
    $department = trim($_POST['department']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    //  CHECK EMPTY FIELDS
    if(empty($name) || empty($username) || empty($email) || empty($password)){
        $message = "Please fill all required fields!";
    }

    //  CHECK PASSWORD MATCH
    elseif($password !== $confirm_password){
        $message = "Passwords do not match!";
    }

    else{
        //  CHECK IF EMAIL EXISTS
        $checkEmail = $conn->query("SELECT * FROM students WHERE email='$email'");
        if($checkEmail->num_rows > 0){
            $message = "Email already exists!";
        }

        //  CHECK IF USERNAME EXISTS
        else{
            $checkUser = $conn->query("SELECT * FROM students WHERE username='$username'");
            if($checkUser->num_rows > 0){
                $message = "Username already exists!";
            }

            else{
                //  HASH PASSWORD
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);

                //  INSERT DATA
                $sql = "INSERT INTO students(full_name, username, email, phone, gender, dob, department, password)
                        VALUES('$name','$username','$email','$phone','$gender','$dob','$department','$hashed_password')";

                if($conn->query($sql)){
                    $message = "Registration Successful! You can now login.";
                } else {
                    $message = "Error: " . $conn->error;
                }
            }
        }
    }
}
?>

<link rel="stylesheet" href="css/style.css">

<div class="container">
<h2>Student Registration</h2>

<!--  MESSAGE DISPLAY -->
<?php if($message != "") echo "<p style='color:red;'>$message</p>"; ?>
<!-- <form method="POST">

<input type="text" name="name" placeholder="Full Name" required>
<input type="text" name="username" placeholder="Username" required>
    <i class="fas fa-envelope"></i>
<input type="email" name="email" placeholder="Email" required>
<input type="text" name="phone" placeholder="Phone">

<select name="gender">
<option value="">Select Gender</option>
<option>Male</option>
<option>Female</option>
</select>

<input type="date" name="dob">
<input type="text" name="department" placeholder="Department">
<i class="fas fa-lock"></i>
<input type="password" name="password" placeholder="Password" required>
<input type="password" name="confirm_password" placeholder="Confirm Password" required>

<button name="register">Register</button>

</form>

<p>Already have an account? <a href="login.php">Login</a></p>
</div> -->
<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<table>
<form method="POST">

<tr>
    <td>
        <div class="input-box">
    <i class="fas fa-user"></i>
    <input type="text" name="name" placeholder="Full Name" required>
</div></td>

<td>
    <div class="input-box">
    <i class="fas fa-user-circle"></i>
    <input type="text" name="username" placeholder="Username" required>
 </div>
</td>
</tr>
   <tr> <td><div class="input-box">

<i class="fas fa-envelope"></i>
    <input type="email" name="email" placeholder="Email" required>
 </div>
</td>

<td>
    <div class="input-box">
    <i class="fas fa-phone"></i>
    <input type="text" name="phone" placeholder="Phone">
</div>
</td>

<tr><td><div class="input-box">
 <i class="fas fa-venus-mars"></i>
    <select name="gender">
        <option value="">Select Gender</option>
        <option>Male</option>
        <option>Female</option>
    </select>
</div></td>

<td><div class="input-box">
    <i class="fas fa-calendar"></i>
    <input type="date" name="dob">
</div>
</td></tr>
<tr>
<td colspan="2"><div class="input-box">
    <i class="fas fa-building"></i>
    <input type="text" name="department" placeholder="Department">
</div>
</td>
</tr>
<td colspan="2"><div class="input-box">
    <i class="fas fa-lock"></i>
    <input type="password" name="password" placeholder="Password" required>
</div></td></tr>

<td colspan="2"><div class="input-box">
    <i class="fas fa-lock"></i>
    <input type="password" name="confirm_password" placeholder="Confirm Password" required>
</div></td>
</tr>
<td colspan="2"><button name="register">
    <i class="fas fa-user-plus"></i> Register
</button>

</form>

=======
<?php
include("includes/db.php");

$message = "";

if(isset($_POST['register'])){

    $name = trim($_POST['name']);
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $gender = $_POST['gender'];
    $dob = $_POST['dob'];
    $department = trim($_POST['department']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    //  CHECK EMPTY FIELDS
    if(empty($name) || empty($username) || empty($email) || empty($password)){
        $message = "Please fill all required fields!";
    }

    //  CHECK PASSWORD MATCH
    elseif($password !== $confirm_password){
        $message = "Passwords do not match!";
    }

    else{
        //  CHECK IF EMAIL EXISTS
        $checkEmail = $conn->query("SELECT * FROM students WHERE email='$email'");
        if($checkEmail->num_rows > 0){
            $message = "Email already exists!";
        }

        //  CHECK IF USERNAME EXISTS
        else{
            $checkUser = $conn->query("SELECT * FROM students WHERE username='$username'");
            if($checkUser->num_rows > 0){
                $message = "Username already exists!";
            }

            else{
                //  HASH PASSWORD
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);

                //  INSERT DATA
                $sql = "INSERT INTO students(full_name, username, email, phone, gender, dob, department, password)
                        VALUES('$name','$username','$email','$phone','$gender','$dob','$department','$hashed_password')";

                if($conn->query($sql)){
                    $message = "Registration Successful! You can now login.";
                } else {
                    $message = "Error: " . $conn->error;
                }
            }
        }
    }
}
?>

<link rel="stylesheet" href="css/style.css">

<div class="container">
<h2>Student Registration</h2>

<!--  MESSAGE DISPLAY -->
<?php if($message != "") echo "<p style='color:red;'>$message</p>"; ?>
<!-- <form method="POST">

<input type="text" name="name" placeholder="Full Name" required>
<input type="text" name="username" placeholder="Username" required>
    <i class="fas fa-envelope"></i>
<input type="email" name="email" placeholder="Email" required>
<input type="text" name="phone" placeholder="Phone">

<select name="gender">
<option value="">Select Gender</option>
<option>Male</option>
<option>Female</option>
</select>

<input type="date" name="dob">
<input type="text" name="department" placeholder="Department">
<i class="fas fa-lock"></i>
<input type="password" name="password" placeholder="Password" required>
<input type="password" name="confirm_password" placeholder="Confirm Password" required>

<button name="register">Register</button>

</form>

<p>Already have an account? <a href="login.php">Login</a></p>
</div> -->
<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<table>
<form method="POST">

<tr>
    <td>
        <div class="input-box">
    <i class="fas fa-user"></i>
    <input type="text" name="name" placeholder="Full Name" required>
</div></td>

<td>
    <div class="input-box">
    <i class="fas fa-user-circle"></i>
    <input type="text" name="username" placeholder="Username" required>
 </div>
</td>
</tr>
   <tr> <td><div class="input-box">

<i class="fas fa-envelope"></i>
    <input type="email" name="email" placeholder="Email" required>
 </div>
</td>

<td>
    <div class="input-box">
    <i class="fas fa-phone"></i>
    <input type="text" name="phone" placeholder="Phone">
</div>
</td>

<tr><td><div class="input-box">
 <i class="fas fa-venus-mars"></i>
    <select name="gender">
        <option value="">Select Gender</option>
        <option>Male</option>
        <option>Female</option>
    </select>
</div></td>

<td><div class="input-box">
    <i class="fas fa-calendar"></i>
    <input type="date" name="dob">
</div>
</td></tr>
<tr>
<td colspan="2"><div class="input-box">
    <i class="fas fa-building"></i>
    <input type="text" name="department" placeholder="Department">
</div>
</td>
</tr>
<td colspan="2"><div class="input-box">
    <i class="fas fa-lock"></i>
    <input type="password" name="password" placeholder="Password" required>
</div></td></tr>

<td colspan="2"><div class="input-box">
    <i class="fas fa-lock"></i>
    <input type="password" name="confirm_password" placeholder="Confirm Password" required>
</div></td>
</tr>
<td colspan="2"><button name="register">
    <i class="fas fa-user-plus"></i> Register
</button>

</form>

>>>>>>> 96cd32a7a1884142b500507ad03a52191a62cec9
<p>Already have an account? <a href="login.php">Login</a></p>