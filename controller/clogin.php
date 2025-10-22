      <?php
include '../config.php';
$admin=new Admin();
if(isset($_POST['submit'])){
   $email=$_POST['email'];
   $pass=$_POST['password'];

   $stmt=$admin->ret("SELECT * FROM `consumer` WHERE `c_email`='$email' AND `c_password`='$pass'");
   $row=$stmt->fetch(PDO::FETCH_ASSOC);
   $count=$stmt->rowCount();
   if($count==0){
   	echo "<script>alert('Invalid Email or Password');window.location.href='../register/c_login.php';</script>";
   }
   else{
   	$_SESSION['c_id']=$row['c_id'];

        echo "<script>alert('Login Successfull');window.location.href='../consumer/template/pages/index.php';</script>";
   	   }
}

?>