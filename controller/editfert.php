<?php
include '../config.php';
$ad=new Admin();


if(isset($_POST['submit'])){
	$name=$_POST['name'];
	$volume=$_POST['volume'];
	$price=$_POST['price'];
	$stock=$_POST['stock'];
	$desc=$_POST['desc'];
	$id=$_POST['id'];
	$path="fertilizer/".basename($_FILES['img']['name']);

	move_uploaded_file($_FILES['img']['tmp_name'], $path);

$st=$ad->cud("UPDATE `fertilizer` SET `fl_name`='$name',`fl_qty`='$volume',`fl_price`='$price',`stock`='$stock',`fl_image`='$path',`fl_desc`='$desc' WHERE `fl_id`='$id'","saved");
echo "<script>alert('Fertilizer Updated Succesfully');window.location.href='../admin/template/pages/viewfert.php';</script>";





}