<?php
include '../config.php';
$ad=new Admin();


$id=$_GET['id'];
$st=$ad->cud("DELETE FROM `information` WHERE `in_id`='$id'","saved");

echo "<script>alert('Information deleted Succesfully');window.location.href='../admin/template/pages/viewinfo.php';</script>";

?>