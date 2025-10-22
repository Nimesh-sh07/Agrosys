
<?php include 'config.php';
$ad=new Admin();
if(!isset($_SESSION['f_id'])){
    $ad->redirect('register/f_login');
}
$flid=$_GET['fid'];

$fid=$_SESSION['f_id'];


$st=$ad->ret("SELECT * FROM `fertilizer` WHERE `fl_id`='$flid'");
$r=$st->fetch(PDO::FETCH_ASSOC);





?>





<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Agrosys</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="Free HTML Templates" name="keywords">
    <meta content="Free HTML Templates" name="description">

    <!-- Favicon -->
    <link href="img/favicon.ico" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600&family=Roboto:wght@500;700&display=swap" rel="stylesheet">

    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">

    <!-- Customized Bootstrap Stylesheet -->
    <link href="css/bootstrap.min.css" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="css/style.css" rel="stylesheet">
    <link href="order.css">
</head>

<body>
    <!-- Topbar Start -->
   <?php include 'topbar.php'; ?>
    <!-- Navbar End -->


    <!-- Hero Start -->
  
    <!-- Hero End -->


    <!-- Products Start -->
   <section class="order-form m-4">
  <div class="container pt-4">
      <div class="row">
          <div class="col-12 px-4">
              <h1>Fertilizer Order Form</h1>
              
              <hr class="mt-1" />
          </div>

          <div class="col-12">
              <div class="row mx-4">
                 <div class="col-12" style="margin-bottom: 20px;">
                      <img src="controller/<?php echo $r['fl_image']; ?>" width="200px" height="200px">
                  </div>

                <form method="post" action="controller/order.php" >
                     <div class="col-sm-16">
                  <div class="col-12">
                      <label class="order-form-label">fertilizer Name</label>
                  </div>
                  <div class="col-12">
                      <div class="form-outline"> 
                          <input type="text" id="form3" class="form-control order-form-input" value="<?php echo $r['fl_name']; ?>" readonly/>
                          <input type="hidden" id="stk" class="form-control order-form-input" value="<?php echo $r['stock']; ?>" readonly/>
                          <input type="hidden" id="" class="form-control order-form-input" value="<?php echo $r['fl_id']; ?>" name="fl_id" readonly/>
                          <input type="hidden" id="" class="form-control order-form-input" value="<?php echo $fid; ?>" name="fid" readonly/>
                      </div>
                  </div>
              </div>
                 
                  <div class="col-sm-6">
                      <div class="form-outline">
                         <label class="form-label" for="form1">Volume(KG)</label>
                          <input type="number" id="form1" class="form-control order-form-input" value="<?php echo $r['fl_qty']; ?>" readonly/>
                         
                      </div>
                  </div>
                  <div class="col-sm-6 mt-2 mt-sm-0">
                      <div class="form-outline">
                        <label class="form-label" for="form2">Price(Rs)</label>
                          <input type="number" class="form-control order-form-input" value="<?php echo $r['fl_price']; ?>"  id="price" readonly />
                          
                      </div>
                  </div>
              </div>

           

              <div class="row mt-3 mx-4">
                  <div class="col-12">
                      <label class="order-form-label">Description</label>
                  </div>
                  <div class="col-12">
                      <div class="form-outline">
                          <input type="text" id="form4" class="form-control order-form-input" value="<?php echo $r['fl_desc']; ?>" readonly/>
                      </div>
                  </div>
              </div>
              <hr>
                <div class="col-sm-6" style="margin-left:30px;margin-top: 20px;">
                      <div class="form-outline">
                         <label class="form-label" for="form1">Order Quantity</label>
                          <input type="number" id="form1" class="form-control order-form-input" onchange="findprice(this.value)" name="qty" required />
                         
                      </div>
                  </div>
                  <div class="col-sm-6 mt-2 mt-sm-0" style="margin-left:30px;margin-bottom: 30px;">
                      <div class="form-outline">
                        <label class="form-label" for="form2">Total Price</label>
                          <input type="number" id="total" class="form-control order-form-input" name="tprice" readonly />
                          
                      </div>
                  </div>
              </div>

              <hr>

              <div class="row mt-3 mx-4">
                <h3>Shipping Details</h3>
                  <div class="col-12">
                      <label class="order-form-label" for="date-picker-example">Full Name</label>
                  </div>
                  <div class="col-12">
                      <div class="form-outline datepicker" data-mdb-toggle-button="false">
                          <input
                          type="text" class="form-control order-form-input" id="datepicker1" data-mdb-toggle="datepicker" name="name" required />
                         
                      </div>
                  </div>
              </div>

              <div class="row mt-3 mx-4">
                  <div class="col-12">
                      <label class="order-form-label">Adress</label>
                  </div>
                  <div class="col-12">
                      <div class="form-outline">
                          <input type="text" id="form5" class="form-control order-form-input" name="address" required />
                          <label class="form-label" for="form5">Street Address</label>
                      </div>
                  </div>
                
                  <div class="col-sm-6 mt-2 pe-sm-2">
                      <div class="form-outline">
                          <input type="text" id="form7" class="form-control order-form-input" name="city" required  />
                          <label class="form-label" for="form7">City</label>
                      </div>
                  </div>
                  <div class="col-sm-6 mt-2 ps-sm-0">
                      <div class="form-outline">
                          <input type="tel" id="form8" class="form-control order-form-input" name="phone" required />
                          <label class="form-label" for="form8">Phone No</label>
                      </div>
                  </div>
                  <div class="col-sm-6 mt-2 pe-sm-2">
                      <div class="form-outline">
                          <input type="number" id="form9" class="form-control order-form-input" name="zip" required />
                          <label class="form-label" for="form9">Postal / Zip Code</label>
                      </div>
                  </div>
                  <div class="col-sm-6 mt-2 ps-sm-0">
                      <div class="form-outline">
                          <input type="text" id="form10" class="form-control order-form-input" name="country" required  />
                          <label class="form-label" for="form10">Country</label>
                      </div>
                  </div>
                   <div class="col-sm-6 mt-2 ps-sm-1" style="margin-left:8px">
                      <div class="form-outline">
                          <input type="email" id="form10" class="form-control order-form-input" name="email" required />
                          <label class="form-label" for="form10">Email</label>
                      </div>
                  </div>
              </div>

             
              <div class="row mt-3">
                  <div class="col-12">
                      <button name="submit" id="btnSubmit" class="btn btn-primary d-block mx-auto btn-submit">Submit</button>
                  </div>
              </div>
            </form>
          </div>
      </div>
  </div>
</section>











               
                
            </div>
        </div>
    </div>
    <!-- Products End -->



    <!-- Features Start -->
    
    <!-- Features Start -->
    

    <!-- Footer Start -->
    <div class="container-fluid bg-footer bg-primary text-white mt-5">
        <div class="container">
            <div class="row gx-5">
                <div class="col-lg-8 col-md-6">
                    <div class="row gx-5">
                        <div class="col-lg-4 col-md-12 pt-5 mb-5">
                            <h4 class="text-white mb-4">Get In Touch</h4>
                            <div class="d-flex mb-2">
                                <i class="bi bi-geo-alt text-white me-2"></i>
                                <p class="text-white mb-0">123 Street, New York, USA</p>
                            </div>
                            <div class="d-flex mb-2">
                                <i class="bi bi-envelope-open text-white me-2"></i>
                                <p class="text-white mb-0">info@example.com</p>
                            </div>
                            <div class="d-flex mb-2">
                                <i class="bi bi-telephone text-white me-2"></i>
                                <p class="text-white mb-0">+012 345 67890</p>
                            </div>
                            <div class="d-flex mt-4">
                                <a class="btn btn-secondary btn-square rounded-circle me-2" href="#"><i class="fab fa-twitter"></i></a>
                                <a class="btn btn-secondary btn-square rounded-circle me-2" href="#"><i class="fab fa-facebook-f"></i></a>
                                <a class="btn btn-secondary btn-square rounded-circle me-2" href="#"><i class="fab fa-linkedin-in"></i></a>
                                <a class="btn btn-secondary btn-square rounded-circle" href="#"><i class="fab fa-instagram"></i></a>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-12 pt-0 pt-lg-5 mb-5">
                            <h4 class="text-white mb-4">Quick Links</h4>
                            <div class="d-flex flex-column justify-content-start">
                                <a class="text-white mb-2" href="#"><i class="bi bi-arrow-right text-white me-2"></i>Home</a>
                                <a class="text-white mb-2" href="#"><i class="bi bi-arrow-right text-white me-2"></i>About Us</a>
                                <a class="text-white mb-2" href="#"><i class="bi bi-arrow-right text-white me-2"></i>Our Services</a>
                                <a class="text-white mb-2" href="#"><i class="bi bi-arrow-right text-white me-2"></i>Meet The Team</a>
                                <a class="text-white mb-2" href="#"><i class="bi bi-arrow-right text-white me-2"></i>Latest Blog</a>
                                <a class="text-white" href="#"><i class="bi bi-arrow-right text-white me-2"></i>Contact Us</a>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-12 pt-0 pt-lg-5 mb-5">
                            <h4 class="text-white mb-4">Popular Links</h4>
                            <div class="d-flex flex-column justify-content-start">
                                <a class="text-white mb-2" href="#"><i class="bi bi-arrow-right text-white me-2"></i>Home</a>
                                <a class="text-white mb-2" href="#"><i class="bi bi-arrow-right text-white me-2"></i>About Us</a>
                                <a class="text-white mb-2" href="#"><i class="bi bi-arrow-right text-white me-2"></i>Our Services</a>
                                <a class="text-white mb-2" href="#"><i class="bi bi-arrow-right text-white me-2"></i>Meet The Team</a>
                                <a class="text-white mb-2" href="#"><i class="bi bi-arrow-right text-white me-2"></i>Latest Blog</a>
                                <a class="text-white" href="#"><i class="bi bi-arrow-right text-white me-2"></i>Contact Us</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mt-lg-n5">
                    <div class="d-flex flex-column align-items-center justify-content-center text-center h-100 bg-secondary p-5">
                        <h4 class="text-white">Newsletter</h4>
                        <h6 class="text-white">Subscribe Our Newsletter</h6>
                        <p>Amet justo diam dolor rebum lorem sit stet sea justo kasd</p>
                        <form action="">
                            <div class="input-group">
                                <input type="text" class="form-control border-white p-3" placeholder="Your Email">
                                <button class="btn btn-primary">Sign Up</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="container-fluid bg-dark text-white py-4">
        <div class="container text-center">
            <p class="mb-0">&copy; <a class="text-secondary fw-bold" href="#">Your Site Name</a>. All Rights Reserved. Designed by <a class="text-secondary fw-bold" href="https://htmlcodex.com">HTML Codex</a></p>
            <br>Distributed By: <a class="text-secondary fw-bold" href="https://themewagon.com" target="_blank">ThemeWagon</a>
        </div>
    </div>
    <!-- Footer End -->


    <!-- Back to Top -->
    <a href="#" class="btn btn-secondary py-3 fs-4 back-to-top"><i class="bi bi-arrow-up"></i></a>


    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="lib/easing/easing.min.js"></script>
    <script src="lib/waypoints/waypoints.min.js"></script>
    <script src="lib/counterup/counterup.min.js"></script>
    <script src="lib/owlcarousel/owl.carousel.min.js"></script>

    <!-- Template Javascript -->
    <script src="js/main.js"></script>
    <script type="text/javascript">
        function findprice(qty){

          var p=document.getElementById("price").value;
          var stk=document.getElementById("stk").value;
         

          if(stk>qty || stk==qty){
              var t=p*qty;
            console.log(t);

          
            document.getElementById("total").value=t;

          }else{
            alert("Enter the value less than "+stk);
          }

       

          
        }
    </script>
</body>

</html>