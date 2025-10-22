<?php
include '../config.php';
$ad=new Admin();


if(isset($_POST['submit'])){
	$name=$_POST['name'];
	$volume=$_POST['volume'];
	$price=$_POST['price'];
	$stock=$_POST['stock'];
	$desc=$_POST['desc'];
	$path="fertilizer/".basename($_FILES['img']['name']);

	move_uploaded_file($_FILES['img']['tmp_name'], $path);


	$st=$ad->cud("INSERT INTO `fertilizer`(`fl_name`,`fl_qty`,`fl_price`,`stock`,`fl_image`,`fl_desc`,`fl_status`) VALUES ('$name','$volume','$price','$stock','$path','$desc','available')","saved");


		echo "<script>alert('Fertilizer added Succesfully');window.location.href='../admin/template/pages/viewfert.php';</script>";





}