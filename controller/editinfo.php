<?php
include '../config.php';
$ad=new Admin();


if(isset($_POST['submit'])){
	$name=$_POST['name'];
	$id=$_POST['id'];

	$desc=$_POST['desc'];
	$path="info_image/".basename($_FILES['img']['name']);

	move_uploaded_file($_FILES['img']['tmp_name'], $path);

	$st=$ad->cud("UPDATE `information` SET `in_title`='$name',`in_image`='$path',`in_details`='$desc' WHERE `in_id`='$id'","saved");


		echo "<script>alert('Information Updated Succesfully');window.location.href='../admin/template/pages/viewinfo.php';</script>";








}