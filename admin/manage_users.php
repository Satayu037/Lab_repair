<?php
include("../guard.php");
include("../config/db.php");

if(isset($_GET['del'])){
    $conn->query("DELETE FROM users WHERE id=$_GET[del]");
}

$rs = $conn->query("SELECT * FROM users");
?>

<h3>ผู้ใช้ทั้งหมด</h3>

<?php while($u=$rs->fetch_assoc()){ ?>
<p>
<?= $u['username'] ?> (<?= $u['role'] ?>)
<a href="?del=<?= $u['id'] ?>">ลบ</a>
</p>
<?php } ?>
