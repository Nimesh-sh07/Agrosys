<?php
include '../config.php';
$ad=new Admin();


if(isset($_POST['submit'])){
	$name=$_POST['name'];
	$id=$_POST['poid'];

	$desc=$_POST['desc'];
	$path="info_image/".basename($_FILES['img']['name']);

	move_uploaded_file($_FILES['img']['tmp_name'], $path);

	$st=$ad->cud("UPDATE `post` SET `potitle`='$name',`poimage`='$path',`podesc`='$desc' WHERE `po_id`='$id'","saved");


		echo "<script>alert('Post Updated Succesfully');window.location.href='../admin/template/pages/viewpost.php';</script>";








}