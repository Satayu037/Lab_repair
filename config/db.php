<?php
$conn = new mysqli("localhost","root","","lab_repair_system");
$conn->set_charset("utf8");
if($conn->connect_error){
    die("DB Error: ".$conn->connect_error);
}
?>
