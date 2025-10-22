<?php
include '../config.php';
$ad=new Admin();

$id=$_GET['id'];

$s=$ad->cud("UPDATE `order_ferti` SET `or_status`='denied' WHERE `o_id`='$id'","updated");
echo "<script>alert('Request for Order has been denied');
		window.location.href='../admin/template/pages/orderfertilizer.php';</script>";





?>