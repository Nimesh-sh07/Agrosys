<?php
include '../config.php';
$ad=new Admin();


$id=$_GET['id'];
$st=$ad->cud("DELETE FROM `post` WHERE `po_id`='$id'","saved");

echo "<script>alert('post deleted Succesfully');window.location.href='../admin/template/pages/viewpost.php';</script>";

?>