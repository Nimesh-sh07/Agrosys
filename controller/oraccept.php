<?php
include '../config.php';
$ad=new Admin();

$id=$_GET['oid'];
$flid=$_GET['flid'];
$qty=$_GET['qty'];


$std=$ad->ret("SELECT * FROM `fertilizer` WHERE `fl_id`='$flid'");
$r=$std->fetch(PDO::FETCH_ASSOC);
$stock=$r['stock'];
$new_stock=$stock-$qty;

$s=$ad->cud("UPDATE `order_ferti` SET `or_status`='accepted' WHERE `o_id`='$id'","updated");
$sm=$ad->cud("UPDATE `fertilizer` SET `stock`='$new_stock' WHERE `fl_id`='$flid'","updated");
$st=$ad->ret("SELECT * FROM `fertilizer` WHERE `fl_id`='$flid'");
$rt=$st->fetch(PDO::FETCH_ASSOC);
if($rt['stock']==0){
	$sm=$ad->cud("UPDATE `fertilizer` SET `fl_status`='out of stock' WHERE `fl_id`='$flid'","updated");
}
echo "<script>alert('Request for Order has been aceepted');
		window.location.href='../admin/template/pages/orderfertilizer.php';</script>";





?>