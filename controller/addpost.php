<?php
include '../config.php';
$ad=new Admin();


if(isset($_POST['submit'])){
	$name=$_POST['name'];

	$desc=$_POST['desc'];
	$path="info_image/".basename($_FILES['img']['name']);

	move_uploaded_file($_FILES['img']['tmp_name'], $path);

	$st=$ad->cud("INSERT INTO `post`(`potitle`,`poimage`,`podesc`)VALUES('$name','$path','$desc')","saved");


		echo "<script>alert('Post has been added Succesfully');window.location.href='../admin/template/pages/viewpost.php';</script>";








}

?>