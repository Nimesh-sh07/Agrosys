<?php
include '../config.php';
$ad=new Admin();


$id=$_GET['id'];
$st=$ad->cud("DELETE FROM `consumer` WHERE `c_id`='$id'","saved");

echo "<script>alert('Consumer Details deleted Succesfully');window.location.href='../admin/template/pages/viewconsumer.php';</script>";

?>