<?php
session_start();
if(!isset($_SESSION['user_id'])){
    header("location:/lab_repair_system/auth/login.php");
    exit;
}
