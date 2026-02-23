<?php
$conn = mysqli_connect("localhost","root","","repair_system");
mysqli_set_charset($conn,"utf8");
if(!$conn){ die("DB Error"); }