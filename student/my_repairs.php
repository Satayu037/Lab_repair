<?php
include "../config/db.php";
include "../navbar.php";
session_start();
if(!isset($_SESSION['user_id'])) header("Location: ../auth/login.php");

$uid = $_SESSION['user_id'];
$q = $conn->query("SELECT * FROM repairs WHERE user_id=$uid ORDER BY created_at DESC");
?>

<div class="container mt-4">
<h4 class="mb-3">📋 รายการแจ้งซ่อมของฉัน</h4>
<table class="table table-striped table-hover">
<thead class="table-dark">
<tr>
<th>อุปกรณ์</th>
<th>รายละเอียด</th>
<th>สถานะ</th>
<th>วันที่แจ้ง</th>
</tr>
</thead>
<tbody>
<?php while($r = $q->fetch_assoc()){ ?>
<tr>
<td><?= htmlspecialchars($r['equipment']) ?></td>
<td><?= htmlspecialchars($r['description']) ?></td>
<td>
<?php
$status = $r['status'];
if($status=="รอซ่อม") echo "<span class='badge bg-secondary'>รอซ่อม</span>";
elseif($status=="กำลังซ่อม") echo "<span class='badge bg-warning text-dark'>กำลังซ่อม</span>";
else echo "<span class='badge bg-success'>เสร็จสิ้น</span>";
?>
</td>
<td><?= $r['created_at'] ?></td>
</tr>
<?php } ?>
</tbody>
</table>
</div>
