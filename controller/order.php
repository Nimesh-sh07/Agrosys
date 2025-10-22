<?php
include '../config.php';
$ad=new Admin();


if(isset($_POST['submit'])){
	$name=$_POST['name'];
	$email=$_POST['email'];
	
	$address=$_POST['address'];
	$phone=$_POST['phone'];
	$fl_id=$_POST['fl_id'];
	$fid=$_POST['fid'];
	$qty=$_POST['qty'];
	$tprice=$_POST['tprice'];
	$city=$_POST['city'];
	$country=$_POST['country'];
	$zip=$_POST['zip'];






	$st=$ad->cud("INSERT INTO `order_ferti`(`f_id`, `fl_id`, `or_qty`, `total_price`, `name`, `phone`, `email`, `address`, `city`, `country`, `zip`, `or_status`) VALUES ('$fid','$fl_id','$qty','$tprice','$name','$phone','$email','$address','$city','$country','$zip','ordered')","saved");


	echo "<script>alert('Order Placed Successfully');window.location.href='../status.php';</script>";







}




?>