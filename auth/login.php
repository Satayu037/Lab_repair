<?php
include "../config/db.php";
session_start();

if($_POST){
    $login = $_POST['login'];
    $pass = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE username=? OR email=? LIMIT 1");
    $stmt->bind_param("ss",$login,$login);
    $stmt->execute();
    $res = $stmt->get_result();
    $user = $res->fetch_assoc();
    $stmt->close();

    if($user && password_verify($pass,$user['password'])){
        $_SESSION['user_id']=$user['id'];
        $_SESSION['role']=$user['role'];
        if($user['role']=='admin') header("Location: ../admin/dashboard.php");
        else header("Location: ../student/dashboard.php");
        exit;
    } else {
        $error = "Username/Email หรือ Password ไม่ถูกต้อง";
    }
}
?>

<?php include "../navbar.php"; ?>
<div class="container mt-5">
<div class="row justify-content-center">
<div class="col-md-4">
<div class="card shadow">
<div class="card-body">
<h4 class="text-center mb-3">
<i class="bi bi-lock-fill"></i> เข้าสู่ระบบ
</h4>

<?php if(isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>

<form method="post">
<input name="login" class="form-control mb-2" placeholder="Username หรือ Email" required>
<input name="password" type="password" class="form-control mb-3" placeholder="รหัสผ่าน" required>
<button class="btn btn-success w-100">เข้าสู่ระบบ</button>
</form>
</div>
</div>
</div>
</div>
</div>
