<?php
include '../config.php';
$ad=new Admin();


if(isset($_POST['submit'])){
	$name=$_POST['name'];
	$email=$_POST['email'];
	$password=$_POST['password'];
	$address=$_POST['address'];
	$phone=$_POST['phone'];
	$path="cus_image/".basename($_FILES['img']['name']);

	move_uploaded_file($_FILES['img']['tmp_name'], $path);


	$st=$ad->ret("SELECT * FROM `consumer` WHERE `c_email`='$email'");
	$c=$st->rowCount();

	if($c==0){
		$stmt=$ad->cud("INSERT INTO `consumer`(`c_name`, `c_email`, `c_password`, `c_address`, `c_phone`, `c_profile`) VALUES ('$name','$email','$password','$address','$phone','$path') ","saved");

	echo "<script>alert('Customer details added Succesfully');window.location.href='../admin/template/pages/viewconsumer.php';</script>";

	}else{
			echo "<script>alert('Email already Exists...please try again');window.location.href='../admin/template/pages/addconsumer.php';</script>";

	}

	
}




?>