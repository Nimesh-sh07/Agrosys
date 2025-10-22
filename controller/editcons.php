<?php
include '../config.php';
$ad=new Admin();


if(isset($_POST['submit'])){
	$name=$_POST['name'];
	$cid=$_POST['cid'];
	$email=$_POST['email'];
	
	$address=$_POST['address'];
	$phone=$_POST['phone'];
	$path="cus_image/".basename($_FILES['img']['name']);

	move_uploaded_file($_FILES['img']['tmp_name'], $path);



		$stmt=$ad->cud("UPDATE `consumer` SET `c_name`='$name',`c_email`='$email',`c_address`='$address',`c_phone`='$phone',`c_profile`='$path' WHERE `c_id`='$cid'","saved");

	echo "<script>alert('Customer details Updated Succesfully');window.location.href='../admin/template/pages/viewconsumer.php';</script>";

	

	
}




?>