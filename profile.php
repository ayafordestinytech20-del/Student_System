<<<<<<< HEAD
<?php
session_start();
include("includes/db.php");

if(!isset($_SESSION['id'])){
    header("Location: login.php");
    exit();
}

$id = $_SESSION['id'];
$message = "";

// UPDATE PROFILE
if(isset($_POST['update'])){

    $name = trim($_POST['name']);
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $gender = $_POST['gender'];
    $dob = $_POST['dob'];
    $department = trim($_POST['department']);

    if(!empty($_FILES['profile_pic']['name'])){
        $fileName = time() . "_" . $_FILES['profile_pic']['name'];
        $target = "uploads/" . $fileName;

        move_uploaded_file($_FILES['profile_pic']['tmp_name'], $target);

        $conn->query("UPDATE students SET 
            full_name='$name',
            username='$username',
            email='$email',
            phone='$phone',
            gender='$gender',
            dob='$dob',
            department='$department',
            profile_pic='$fileName'
            WHERE id='$id'");
    } else {
        $conn->query("UPDATE students SET 
            full_name='$name',
            username='$username',
            email='$email',
            phone='$phone',
            gender='$gender',
            dob='$dob',
            department='$department'
            WHERE id='$id'");
    }

    $message = "Profile updated successfully!";
}

$user = $conn->query("SELECT * FROM students WHERE id='$id'")->fetch_assoc();
?>

<link rel="stylesheet" href="css/profile.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<div class="dashboard">

<!-- LEFT CARD -->
<div class="card">
   <img id="preview" src="<?php 
    echo !empty($user['profile_pic']) ? 'uploads/'.$user['profile_pic'] : 'uploads/default.png'; 
?>" width="120" height="120" style="border-radius:50%; object-fit:cover;">
    <h3><?php echo $user['full_name']; ?></h3>
    <p><i class="fas fa-envelope"></i> <?php echo $user['email']; ?></p>
    <p><i class="fas fa-user"></i> <?php echo $user['username']; ?></p>

    <a href="logout.php" class="logout">
        <i class="fas fa-sign-out-alt"></i> Logout
    </a>
</div>

<!-- RIGHT FORM -->
<div class="form-box">

<h2><i class="fas fa-user-edit"></i> Edit Profile</h2>

<?php if($message) echo "<p class='msg'>$message</p>"; ?>

<form method="POST" enctype="multipart/form-data">

<div class="input-group">
<i class="fas fa-user"></i>
<input type="text" name="name" value="<?php echo $user['full_name']; ?>" required>
</div>

<div class="input-group">
<i class="fas fa-id-badge"></i>
<input type="text" name="username" value="<?php echo $user['username']; ?>" required>
</div>

<div class="input-group">
<i class="fas fa-envelope"></i>
<input type="email" name="email" value="<?php echo $user['email']; ?>" required>
</div>

<div class="input-group">
<i class="fas fa-phone"></i>
<input type="text" name="phone" value="<?php echo $user['phone']; ?>">
</div>

<div class="input-group">
<i class="fas fa-venus-mars"></i>
<select name="gender">
<option <?php if($user['gender']=="Male") echo "selected"; ?>>Male</option>
<option <?php if($user['gender']=="Female") echo "selected"; ?>>Female</option>
</select>
</div>

<div class="input-group">
<i class="fas fa-calendar"></i>
<input type="date" name="dob" value="<?php echo $user['dob']; ?>">
</div>

<div class="input-group">
<i class="fas fa-building"></i>
<input type="text" name="department" value="<?php echo $user['department']; ?>">
</div>

<div class="input-group">
<i class="fas fa-image"></i>
<input type="file" name="profile_pic" onchange="previewImage(event)">
</div>

<button name="update">
<i class="fas fa-save"></i> Save Changes
</button>

</form>
</div>
</div>

<script>
function previewImage(event){
    const reader = new FileReader();
    reader.onload = function(){
        document.getElementById('preview').src = reader.result;
    }
    reader.readAsDataURL(event.target.files[0]);
}
=======
<?php
session_start();
include("includes/db.php");

if(!isset($_SESSION['id'])){
    header("Location: login.php");
    exit();
}

$id = $_SESSION['id'];
$message = "";

// UPDATE PROFILE
if(isset($_POST['update'])){

    $name = trim($_POST['name']);
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $gender = $_POST['gender'];
    $dob = $_POST['dob'];
    $department = trim($_POST['department']);

    if(!empty($_FILES['profile_pic']['name'])){
        $fileName = time() . "_" . $_FILES['profile_pic']['name'];
        $target = "uploads/" . $fileName;

        move_uploaded_file($_FILES['profile_pic']['tmp_name'], $target);

        $conn->query("UPDATE students SET 
            full_name='$name',
            username='$username',
            email='$email',
            phone='$phone',
            gender='$gender',
            dob='$dob',
            department='$department',
            profile_pic='$fileName'
            WHERE id='$id'");
    } else {
        $conn->query("UPDATE students SET 
            full_name='$name',
            username='$username',
            email='$email',
            phone='$phone',
            gender='$gender',
            dob='$dob',
            department='$department'
            WHERE id='$id'");
    }

    $message = "Profile updated successfully!";
}

$user = $conn->query("SELECT * FROM students WHERE id='$id'")->fetch_assoc();
?>

<link rel="stylesheet" href="css/profile.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<div class="dashboard">

<!-- LEFT CARD -->
<div class="card">
   <img id="preview" src="<?php 
    echo !empty($user['profile_pic']) ? 'uploads/'.$user['profile_pic'] : 'uploads/default.png'; 
?>" width="120" height="120" style="border-radius:50%; object-fit:cover;">
    <h3><?php echo $user['full_name']; ?></h3>
    <p><i class="fas fa-envelope"></i> <?php echo $user['email']; ?></p>
    <p><i class="fas fa-user"></i> <?php echo $user['username']; ?></p>

    <a href="logout.php" class="logout">
        <i class="fas fa-sign-out-alt"></i> Logout
    </a>
</div>

<!-- RIGHT FORM -->
<div class="form-box">

<h2><i class="fas fa-user-edit"></i> Edit Profile</h2>

<?php if($message) echo "<p class='msg'>$message</p>"; ?>

<form method="POST" enctype="multipart/form-data">

<div class="input-group">
<i class="fas fa-user"></i>
<input type="text" name="name" value="<?php echo $user['full_name']; ?>" required>
</div>

<div class="input-group">
<i class="fas fa-id-badge"></i>
<input type="text" name="username" value="<?php echo $user['username']; ?>" required>
</div>

<div class="input-group">
<i class="fas fa-envelope"></i>
<input type="email" name="email" value="<?php echo $user['email']; ?>" required>
</div>

<div class="input-group">
<i class="fas fa-phone"></i>
<input type="text" name="phone" value="<?php echo $user['phone']; ?>">
</div>

<div class="input-group">
<i class="fas fa-venus-mars"></i>
<select name="gender">
<option <?php if($user['gender']=="Male") echo "selected"; ?>>Male</option>
<option <?php if($user['gender']=="Female") echo "selected"; ?>>Female</option>
</select>
</div>

<div class="input-group">
<i class="fas fa-calendar"></i>
<input type="date" name="dob" value="<?php echo $user['dob']; ?>">
</div>

<div class="input-group">
<i class="fas fa-building"></i>
<input type="text" name="department" value="<?php echo $user['department']; ?>">
</div>

<div class="input-group">
<i class="fas fa-image"></i>
<input type="file" name="profile_pic" onchange="previewImage(event)">
</div>

<button name="update">
<i class="fas fa-save"></i> Save Changes
</button>

</form>
</div>
</div>

<script>
function previewImage(event){
    const reader = new FileReader();
    reader.onload = function(){
        document.getElementById('preview').src = reader.result;
    }
    reader.readAsDataURL(event.target.files[0]);
}
>>>>>>> 96cd32a7a1884142b500507ad03a52191a62cec9
</script>