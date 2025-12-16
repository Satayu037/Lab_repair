<?php
include "../config/db.php";
session_start();

if($_POST){
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if(!str_ends_with($email,'@webmail.npru.ac.th')){
        die("Email ไม่ถูกต้อง");
    }

    $passHash = password_hash($password, PASSWORD_DEFAULT);
    
    $stmt = $conn->prepare("INSERT INTO users(username,email,password,role) VALUES (?,?,?, 'student')");
    $stmt->bind_param("sss",$username,$email,$passHash);
    $stmt->execute();
    $stmt->close();

    header("Location: login.php");
    exit;
}
?>

<?php include "../navbar.php"; ?>
<div class="container col-md-4 mt-5">
<h4>Register</h4>
<form method="post">
<input name="username" class="form-control mb-2" placeholder="Username" required>
<input name="email" class="form-control mb-2" placeholder="Email@webmail.npru.ac.th" required>
<input type="password" name="password" class="form-control mb-2" placeholder="Password" required>
<button class="btn btn-success w-100">Register</button>
</form>
</div>
