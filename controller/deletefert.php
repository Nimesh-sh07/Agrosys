<?php
include '../config.php';
$ad=new Admin();


$id=$_GET['id'];
$st=$ad->cud("DELETE FROM `fertilizer` WHERE `fl_id`='$id'","saved");

echo "<script>alert('Fertilizer deleted Succesfully');window.location.href='../admin/template/pages/viewfert.php';</script>";

?>