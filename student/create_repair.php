<?php
include "../config/db.php";
session_start();
if(!isset($_SESSION['user_id'])) header("Location: ../auth/login.php");

if($_POST){
    $equipment = $_POST['equipment'];
    $desc = $_POST['desc'];
    $uid = $_SESSION['user_id'];

    $stmt = $conn->prepare("INSERT INTO repairs(user_id,equipment,description) VALUES (?,?,?)");
    $stmt->bind_param("iss",$uid,$equipment,$desc);
    $stmt->execute();
    $stmt->close();

    header("Location: my_repairs.php");
    exit;
}
include "../navbar.php";
?>

<div class="container col-md-6 mt-4">
<h4>แจ้งซ่อม</h4>
<form method="post">
<select name="equipment" class="form-select mb-2">
<option>คอมพิวเตอร์</option>
<option>โปรเจคเตอร์</option>
<option>เครื่องพิมพ์</option>
<option>อื่นๆ</option>
</select>
<textarea name="desc" class="form-control mb-2" placeholder="รายละเอียด"></textarea>
<button class="btn btn-success">บันทึก</button>
</form>
</div>
