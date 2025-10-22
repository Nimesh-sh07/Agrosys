<?php
include '../config.php';
$ad=new Admin();


if(isset($_POST['submit'])){
	$message=$_POST['message'];

	$oid=$_POST['oid'];
	$fid=$_POST['fid'];
	
    $s=$ad->cud("INSERT INTO `feedback`( `feed_msg`,`f_id`,`o_id`) VALUES ('$message','$fid','$oid')","saved");

    $s1=$ad->cud("UPDATE `order_ferti` SET `or_status`='feedback sent' WHERE `o_id`='$oid'","updated");
    echo "<script>alert(' Thank you for your feedback');window.location.href='../status.php';</script>";




}


?>