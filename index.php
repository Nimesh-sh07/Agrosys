<?php include 'config.php';
$ad=new Admin();
// if(!isset($_SESSION['f_id'])){
//     $ad->redirect('register/f_login');
// }

$st=$ad->ret("SELECT * FROM `information`");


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

    <style type="text/css">.blog-item img{height: 250px}</style>
</head>

<body>
    <!-- Topbar Start -->
  <?php
    include 'topbar.php';
  ?> 


    <!-- Navbar End -->


    <!-- Carousel Start -->
    <div class="container-fluid p-0">
        <div id="header-carousel" class="carousel slide carousel-fade" data-bs-ride="carousel">
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <img class="w-100" src="img/bgc.jpg" alt="Image">
                    <div class="carousel-caption top-0 bottom-0 start-0 end-0 d-flex flex-column align-items-center justify-content-center">
                        <div class="text-start p-5" style="max-width: 900px;">
                            <h3 class="text-white">Land renting</h3>
                            <h1 class="display-1 text-white mb-md-4">Agrosys</h1>
                        <!--     <a href="" class="btn btn-primary py-md-3 px-md-5 me-3">Explore</a>
                            <a href="" class="btn btn-secondary py-md-3 px-md-5">Contact</a> -->
                        </div>
                    </div>
                </div>
             <!--    <div class="carousel-item">
                    <img class="w-100" src="img/bgt.jpg" alt="Image">
                    <div class="carousel-caption top-0 bottom-0 start-0 end-0 d-flex flex-column align-items-center justify-content-center">
                        <div class="text-start p-5" style="max-width: 900px;">
                            <h3 class="text-white">Land renting</h3>
                            <h1 class="display-1 text-white mb-md-4">Agrosys</h1>
                            <a href="" class="btn btn-primary py-md-3 px-md-5 me-3">Explore</a>
                            <a href="" class="btn btn-secondary py-md-3 px-md-5">Contact</a>
                        </div>
                    </div>
                </div> -->
            </div>
           <!--  <button class="carousel-control-prev" type="button" data-bs-target="#header-carousel"
                data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#header-carousel"
                data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button> -->
        </div>
    </div>
    <!-- Carousel End -->


    <!-- Banner Start -->
    <div class="container-fluid banner mb-5">
        <div class="container">
            <div class="row gx-0">
                <div class="col-md-6">
                    <div class="bg-primary bg-vegetable d-flex flex-column justify-content-center p-5" style="height: 300px;">
                        <h3 class="text-white mb-3">For Farmers...</h3>
                        <p class="text-white">Farmers nowadays face many problems in cultivating crops and maintaining it. Our web application helps in guiding the path to overcome this problem. </p>
                        
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="bg-secondary bg-fruit d-flex flex-column justify-content-center p-5" style="height: 300px;">
                        <h3 class="text-white mb-3">For Supervisor...</h3>
                        <p class="text-white">We provide wages for the workers and provide employability for the unemployed</p>
                     
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Banner Start -->


    <!-- About Start -->
    <div class="container-fluid about pt-5">
        <div class="container">
            <div class="row gx-5">
                <div class="col-lg-6 mb-5 mb-lg-0">
                    <div class="d-flex h-100 border border-5 border-primary border-bottom-0">
                        <img class="img-fluid " src="img/about.jpeg">
                    </div>
                </div>
                <div class="col-lg-6 pb-5">
                    <div class="mb-3 pb-2">
                        <h6 class="text-primary text-uppercase">About Us</h6>
                        <h1 class="display-5">We Produce good services to customers</h1>
                    </div>
                    <p class="mb-4">Farmers nowadays face many problems in cultivating crops and maintaining it. Our web application helps in guiding the path to overcome this problem. We tie up with farmer who give their land for some extend of time our company arranges man power for it and the final profit will be shared as term and conditions. This website also helps the farmer to gain information and services based on their hometown. Farmers can also purchase product like fertilizer, and farming equipment asper their need. </p>
                    <div class="row gx-5 gy-4">
                        <div class="col-sm-6">
                            <i class="fa fa-seedling display-1 text-secondary"></i>
                             <h4>100% Organic </h4>
                            <p class="mb-0">Our commitment to organic farming practices ensures that our crops are grown without the use of synthetic pesticides, herbicides, or genetically modified organisms</p>
                        </div>
                        <div class="col-sm-6">
                            <i class="fa fa-award display-1 text-secondary"></i>
                            <h4>Farm Specialist</h4>
                            <p class="mb-0"> With our extensive knowledge and expertise in agriculture, we provide tailored solutions and guidance to help farmers maximize their productivity and success.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- About End -->


    <!-- Facts Start -->
    <div class="container-fluid bg-primary facts py-5 mb-5">
        <div class="container py-5">
            <div class="row gx-5 gy-4">
                <div class="col-lg-3 col-md-6">
                    <div class="d-flex">
                        <div class="bg-secondary rounded-circle d-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                            <i class="fa fa-star fs-4 text-white"></i>
                        </div>
                        <div class="ps-4">
                            <h5 class="text-white">Our Experience</h5>
                            <h1 class="display-5 text-white mb-0" data-toggle="counter-up">39</h1>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="d-flex">
                        <div class="bg-secondary rounded-circle d-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                            <i class="fa fa-users fs-4 text-white"></i>
                        </div>
                        <div class="ps-4">
                            <h5 class="text-white">Farm Specialist</h5>
                            <h1 class="display-5 text-white mb-0" data-toggle="counter-up">32</h1>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="d-flex">
                        <div class="bg-secondary rounded-circle d-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                            <i class="fa fa-check fs-4 text-white"></i>
                        </div>
                        <div class="ps-4">
                            <h5 class="text-white">Complete Project</h5>
                            <h1 class="display-5 text-white mb-0" data-toggle="counter-up">27</h1>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="d-flex">
                        <div class="bg-secondary rounded-circle d-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                            <i class="fa fa-mug-hot fs-4 text-white"></i>
                        </div>
                        <div class="ps-4">
                            <h5 class="text-white">Happy Clients</h5>
                            <h1 class="display-5 text-white mb-0" data-toggle="counter-up">25</h1>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Facts End -->
    

    <!-- Services Start -->
    <div class="container-fluid py-5">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-4 col-md-6">
                    <div class="mb-3">
                        <h6 class="text-primary text-uppercase">Services</h6>
                        <h1 class="display-5">Agrosys Services</h1>
                    </div>
                    <p class="mb-4">We provide best services that offered in the modern age</p>
                    <a href="tel:7338328543" class="btn btn-primary py-md-3 px-md-5">Contact Us</a>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="service-item bg-light text-center p-5">
                       <i class="fa fa-seedling display-1 text-primary mb-3"></i>
                        <h4>100% Organic</h4>
                        <p class="mb-0">Our commitment to organic farming practices ensures that our crops are grown without the use of synthetic pesticides, herbicides, or genetically modified organisms</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="service-item bg-light text-center p-5">
                   <i class="fa fa-award display-1 text-primary mb-3"></i>
                        <h4>Farm Specialist</h4>
                        <p class="mb-0">With our extensive knowledge and expertise in agriculture, we provide tailored solutions and guidance to help farmers maximize their productivity and success.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="service-item bg-light text-center p-5">
                        <i class="fa fa-dog display-1 text-primary mb-3"></i>
                        <h4>Healty Cattle</h4>
                        <p class="mb-0">we prioritize the health and well-being of our cattle. Our commitment to raising healthy cattle is evident in our rigorous standards and practices.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="service-item bg-light text-center p-5">
                        <i class="fa fa-tractor display-1 text-primary mb-3"></i>
                        <h4>Modern Truck</h4>
                        <p class="mb-0">Introducing our modern fleet of trucks designed to meet the highest standards of efficiency, safety, and reliability. Features like Advanced Technology, Fuel Efficiency, Enhanced Safety Features, Improved Load Capacity etc.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="service-item bg-light text-center p-5">
                        <i class="fa fa-seedling display-1 text-primary mb-3"></i>
                        <h4>Farming Plans</h4>
                        <p class="mb-0">Our farming plan for cultivating crops focuses on optimizing crop production. Based on factors such as climate, soil conditions, market demand, and your goals, we assist in selecting the most suitable crops for cultivation.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Services End -->


    <!-- Features Start -->
    <div class="container-fluid bg-primary feature py-5 pb-lg-0 my-5">
        <div class="container py-5 pb-lg-0">
            <div class="mx-auto text-center mb-3 pb-2" style="max-width: 500px;">
                <h6 class="text-uppercase text-secondary">Features</h6>
                <h1 class="display-5 text-white">Why Choose Us!!!</h1>
            </div>
            <div class="row g-5">
                <div class="col-lg-3">
                    <div class="text-white mb-5">
                        <div class="bg-secondary rounded-pill d-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                            <i class="fa fa-seedling fs-4 text-white"></i>
                        </div>
                        <h4 class="text-white">100% Organic</h4>
                        <p class="mb-0">Our commitment to organic farming practices ensures that our crops are grown without the use of synthetic pesticides, herbicides, or genetically modified organisms</p>
                    </div>
                    <div class="text-white">
                        <div class="bg-secondary rounded-pill d-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                            <i class="fa fa-award fs-4 text-white"></i>
                        </div>
                        <h4 class="text-white">Farm Specialist</h4>
                        <p class="mb-0">With our extensive knowledge and expertise in agriculture, we provide tailored solutions and guidance to help farmers maximize their productivity and success.</p>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="d-block bg-white h-100 text-center p-5 pb-lg-0">
                        <p>Farmers nowadays face many problems in cultivating crops and maintaining it. Our web application helps in guiding the path to overcome this problem. Our company helps the farmer to get an extra hand in cultivating crops by providing good and experienced labour with affordable wages. We tie up with farmer who give their land for some extend of time our company arranges man power for it and the final profit will be shared as term and conditions. This website also helps the farmer to gain information and services based on their hometown. Farmers can also purchase product like fertilizer, and farming equipment asper their need. The site help in providing the user to get the nearest consumer information and the margin he is providing for those crops. </p>
                        <img class="img-fluid" src="img/feature.jpg" alt="">
                    </div>
                </div>
                <div class="col-lg-3">
                    <div class="text-white mb-5">
                        <div class="bg-secondary rounded-pill d-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                            <i class="fa fa-tractor fs-4 text-white"></i>
                        </div>
                        <h4 class="text-white">Modern Farming</h4>
                        <p class="mb-0">With cutting-edge technologies and innovative practices, we are redefining traditional farming methods and pushing the boundaries of what is possible.</p>
                    </div>
                    <div class="text-white">
                        <div class="bg-secondary rounded-pill d-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                            <i class="fa fa-phone-alt fs-4 text-white"></i>
                        </div>
                        <h4 class="text-white">24/7 Support</h4>
                        <p class="mb-0">We are dedicated to providing 24/7 services to meet the needs of our valued customers and we are committed to being there for you whenever you need us.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Features Start -->


    <!-- Products Start -->
    <div class="container-fluid py-5">
        <div class="container">
            <div class="mx-auto text-center mb-5" style="max-width: 500px;">
                <h6 class="text-primary text-uppercase">Products</h6>
                <h1 class="display-5">Our Fresh & Organic Products</h1>
            </div>
              <div class="row g-5">

       <?php

       $s=$ad->ret("SELECT * FROM `fertilizer`");
       while($r=$s->fetch(PDO::FETCH_ASSOC)){
        ?>



                <div class="col-lg-4 col-md-6" width="200px">
                    <div class="row g-6" >
                        <div class="col-10">
                    <div class="product-item position-relative bg-white d-flex flex-column text-center">
                        <img class="img-fluid mb-4" src="controller/<?php echo $r['fl_image']; ?>" alt="">
                        <h6 class="mb-3"><?php echo $r['fl_name']; ?></h6>
                        <h6 class="mb-3"><?php echo $r['fl_qty']; ?>Kg</h6>
                        <h5 class="text-primary mb-0">RS <?php echo $r['fl_price']; ?></h5>
                        <p><?php echo $r['fl_desc']; ?></p>

                        <?php 
                        if($r['fl_status']=='available'){
                            ?>
                            <div class="btn-action d-flex justify-content-center">
                            <a class="btn bg-primary py-2 px-3" href="order.php?fid=<?php echo $r['fl_id']; ?>" title="order"><i class="bi bi-cart text-white"></i></a>
                           
                        </div>



                       <?php }else{
                        ?>
                        <div class="btn-action d-flex justify-content-center">
                        <button class="badge badge-primary btn-danger">OUT OF STOCK</button>
                    </div>


                        <?php
                       }


                        ?>
                        
                    </div>
                </div>
            </div>
        </div>




      <?php }



       ?>













               
                
            </div>
        </div>
    </div>
    <!-- Products End -->


    <!-- Testimonial Start -->
              <div class="mx-auto text-center mb-5" style="max-width: 500px;">
                <h6 class="text-primary text-uppercase">Feedback</h6>
                <h1 class="display-5">Farmers review</h1>
            </div>
    <div class="container-fluid bg-testimonial py-5 my-5">
        <div class="container py-5">
            <div class="row justify-content-center">
                <div class="col-lg-7">
                    <div class="owl-carousel testimonial-carousel p-5">
                        <div class="testimonial-item text-center text-white">
                            <img class="img-fluid mx-auto p-2 border border-5 border-secondary rounded-circle mb-4" src="img/user.jpg" alt="">
                            <p class="fs-5">Nice product</p>
                            <hr class="mx-auto w-25">
                            <h4 class="text-white mb-0">Sagar</h4>
                        </div>
                        <div class="testimonial-item text-center text-white">
                            <img class="img-fluid mx-auto p-2 border border-5 border-secondary rounded-circle mb-4" src="img/testimonial-2.jpg" alt="">
                            <p class="fs-5">good service</p>
                            <hr class="mx-auto w-25">
                            <h4 class="text-white mb-0">Suresh</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Testimonial End -->



    <!-- Blog Start -->
    <div class="container-fluid py-5">
        <div class="container">
            <div class="mx-auto text-center mb-5" style="max-width: 500px;">
                <h6 class="text-primary text-uppercase">Our Blog</h6>
                <h1 class="display-5">Latest Articles From Our Blog Post</h1>
            </div>

   <div class="container py-5">
        <div class="row g-5">
            <!-- Blog list Start -->
            <div class="col-lg-12">
                <div class="row g-5">


                <?php 
                while($r=$st->fetch(PDO::FETCH_ASSOC)){
                    ?>
                    <div class="col-md-4">
                        <div class="blog-item position-relative overflow-hidden">
                            <img class="img-fluid" src="controller/<?php echo $r['in_image']; ?>" alt="">
                            <a class="blog-overlay" href="gridview.php?id=<?php echo $r['in_id']; ?>">
                                <h4 class="text-white"><?php echo $r['in_title']; ?></h4>
                                <span class="text-white fw-bold"><?php $d= $r['in_date'];
                                $nd=date('d-m-y',strtotime($d));
                                echo $nd; ?></span>
                            </a>
                        </div>
                    </div>
                 
                <?php }



                ?>
                    
          
                </div>
            </div>
            <!-- Blog list End -->

            <!-- Sidebar Start -->
            <div class="col-lg-4">
                <!-- Search Form Start -->
                <div class="mb-5">
                    
                </div>
                <!-- Search Form End -->

                <!-- Category Start -->
              <!--   <div class="mb-5">
                    <h2 class="mb-4">Categories</h2>
                    <div class="d-flex flex-column justify-content-start bg-primary p-4">
                        <a class="fs-5 fw-bold text-white mb-2" href="#"><i class="bi bi-arrow-right me-2"></i>Best Pantation Crops</a>
                       
                </div> -->
                <!-- Category End -->



                <!-- Image Start -->
                <div class="mb-5">
                  
                </div>
                <!-- Image End -->

                <!-- Tags Start -->
                <div class="mb-5">
                   
                </div>
                <!-- Tags End -->

                <!-- Plain Text Start -->
                <div>
                    
                </div>
                <!-- Plain Text End -->
            </div>
            <!-- Sidebar End -->
        </div>
    </div>
</div>
        </div>
    </div>
    <!-- Blog End -->
    

    <!-- Footer Start -->
    

    <?php
        include 'footer.php';
    ?>
        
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
</body>

</html>