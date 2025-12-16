<?php
include "../config/db.php";
include "../navbar.php";

// อัปเดตสถานะ
if(isset($_POST['update'])){
$id = $_POST['id'];
$status = $_POST['status'];
$conn->query("UPDATE repairs SET status='$status' WHERE id=$id");
}

// ลบงานที่เสร็จแล้ว
if(isset($_GET['delete'])){
$conn->query("DELETE FROM repairs WHERE id=".$_GET['delete']);
}

$q = $conn->query("
SELECT repairs.*, users.username
FROM repairs
JOIN users ON repairs.user_id = users.id
ORDER BY created_at DESC
");
?>

<div class="container mt-4">
<h4 class="mb-3">🛠️ จัดการแจ้งซ่อม (Admin)</h4>

<table class="table table-bordered table-hover">
<thead class="table-primary">
<tr>
<th>ผู้แจ้ง</th>
<th>อุปกรณ์</th>
<th>รายละเอียด</th>
<th>สถานะ</th>
<th>จัดการ</th>
</tr>
</thead>

<tbody>
<?php while($r = $q->fetch_assoc()){ ?>
<tr>
<td><?= $r['username'] ?></td>
<td><?= $r['equipment'] ?></td>
<td><?= $r['description'] ?></td>

<td>
<form method="post" class="d-flex gap-2">
<input type="hidden" name="id" value="<?= $r['id'] ?>">
<select name="status" class="form-select form-select-sm">
<option <?= $r['status']=="รอซ่อม"?"selected":"" ?>>รอซ่อม</option>
<option <?= $r['status']=="กำลังซ่อม"?"selected":"" ?>>กำลังซ่อม</option>
<option <?= $r['status']=="เสร็จสิ้น"?"selected":"" ?>>เสร็จสิ้น</option>
</select>
<button name="update" class="btn btn-sm btn-success">
บันทึก
</button>
</form>
</td>

<td>
<?php if($r['status']=="เสร็จสิ้น"){ ?>
<a href="?delete=<?= $r['id'] ?>" 
   class="btn btn-sm btn-danger"
   onclick="return confirm('ลบรายการนี้?')">
ลบ
</a>
<?php } ?>
</td>
</tr>
<?php } ?>
</tbody>
</table>
</div>
