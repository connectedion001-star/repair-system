<?php
require "../config/db.php";
require "../notify.php";

$serial=$_POST['serial'];
$problem=$_POST['problem'];

mysqli_query($conn,"
 INSERT INTO jobs(serial,problem,status)
 VALUES('$serial','$problem','new')
");

$users=mysqli_query($conn,"SELECT fcm_token FROM users");
while($u=mysqli_fetch_assoc($users)){
 sendFCM($u['fcm_token'],"📥 แจ้งซ่อมใหม่","Serial: $serial");
}