<?php
require "../config/db.php";
require "../notify.php";

$id=$_POST['id'];
$status=$_POST['status'];

mysqli_query($conn,"
 UPDATE jobs SET status='$status' WHERE id='$id'
");

$job=mysqli_fetch_assoc(
 mysqli_query($conn,"SELECT serial FROM jobs WHERE id='$id'")
);

$admins=mysqli_query($conn,"
 SELECT fcm_token FROM users WHERE role='admin'
");

$title = $status=="accepted"
 ? "🛠️ ช่างรับงาน"
 : "✅ ปิดงานแล้ว";

while($a=mysqli_fetch_assoc($admins)){
 sendFCM($a['fcm_token'],$title,"Serial: ".$job['serial']);
}