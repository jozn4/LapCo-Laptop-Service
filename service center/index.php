<?php
session_start();
$sid=$_SESSION['centerid'];
include('header.php');

include_once("../dboperation.php");
$obj = new dboperation();
?>
      <!-- banner section start --> 
      <div class="banner_section layout_padding">
         <div class="container-fluid">
            <div class="row">
               <div class="col-md-6">
                  <div id="banner_slider" class="carousel slide" data-ride="carousel">
                     <div class="carousel-inner">
                        <div class="carousel-item active">
                           <div class="banner_taital_main">
                              <h1 class="banner_taital">Lap.Co<br> Service</h1>
                              <p class="banner_text">Expert solutions to keep your laptop running efficiently and reliably</p>
                              <div class="form-group">
                                 <input type="text" class="update_mail" placeholder="Search here" name="Search here">`
                                 <div class="subscribe_bt"><a href="#"><i class="fa fa-arrow-right" aria-hidden="true"></i></a></div>
                              </div>
                           </div>
                        </div>
                        <div class="carousel-item">
                           <div class="banner_taital_main">
                              <h1 class="banner_taital">Lap.co<br> Service</h1>
                              <p class="banner_text">Your one-stop destination for professional laptop repair and performance enhancement</p>
                              <div class="form-group">
                                 <input type="text" class="update_mail" placeholder="Search here" name="Search here">
                                 <div class="subscribe_bt"><a href="#"><i class="fa fa-arrow-right" aria-hidden="true"></i></a></div>
                              </div>
                           </div>
                        </div>
                        <div class="carousel-item">
                           <div class="banner_taital_main">
                              <h1 class="banner_taital">Lap.Co<br> Service</h1>
                              <p class="banner_text">Expert solutions to keep your laptop running efficiently and reliably</p>
                              <div class="form-group">
                                 <input type="text" class="update_mail" placeholder="Search here" name="Search here">
                                 <div class="subscribe_bt"><a href="#"><i class="fa fa-arrow-right" aria-hidden="true"></i></a></div>
                              </div>
                           </div>
                        </div>
                     </div>
                     <a class="carousel-control-prev" href="#banner_slider" role="button" data-slide="prev">
                     <i class="fa fa-angle-left"></i>
                     </a>
                     <a class="carousel-control-next" href="#banner_slider" role="button" data-slide="next">
                     <i class="fa fa-angle-right"></i>
                     </a>
                  </div>
               </div>
               <div class="col-md-6 padding_right0">
                  <div class="banner_img"><img src="images/bg2.png"></div>
               </div>
            </div>
         </div>
      </div>
      <!-- banner section end -->
      <!-- about section start -->
      <div class="about_section layout_padding">
         <div class="container-fluid">
            <div class="row">
               <div class="col-md-6">
                  <div class="about_img"><img src="images/bg3.png"></div>
               </div>
               <div class="col-md-6">
                  <h3 class="about_taital">About Lap.Co</h3>
                    <p class="about_text">At Lap.Co, we are committed to delivering high-quality laptop repair and maintenance services with precision and care. Our mission is to ensure that every customer receives reliable solutions, whether it’s hardware repair, software troubleshooting, or general servicing. With a team of experienced technicians, we strive to minimize downtime and restore your device to peak performance. At Lap.Co, your satisfaction is our priority — because your laptop deserves expert hands.</p>
                    <div class="readmore_btn"><a href="#">Read More<span class="arrow_icon"><i class="fa fa-long-arrow-right" aria-hidden="true"></i></span></a></div>
               </div>
            </div>
         </div>
      </div>
      <!-- about section end -->
      <!-- models section start -->
      <div class="models_section layout_padding" id="1">
         <div class="container">
            <div class="row">
               <div class="col-md-12">
                  <h1 class="models_taital">Our Services</h1>
               </div>
            </div>


            <?php
$s="SELECT * from tbl_service s inner join tbl_servicecenter sc on sc.servicecenter_id=s.servicecenter_id where s.servicecenter_id=$sid";
$res=$obj->executequery($s);
$i=1;
              while ($display = mysqli_fetch_assoc($res)) {

            ?>
            <div class="models_section_2">
               <div class="row">
                  <div class="col-md-6">
                     <div class="models_img"><img src="images/bg4.png"></div>
                  </div>
                  <div class="col-md-6">
                     <h3 class="carolo_text"><span class="number_text"><?php echo $i ?></span><?php echo $display['servicename'];?></h3>
                     <p class="ullamco_text"><?php echo $display['description'];?></p>
                    <div class="price_main">
    <div class="read_btn">
        <a href="serviceedit.php?id=<?php echo $display['service_id']; ?>">Edit <span class="arrow_icon"><i class="fa fa-long-arrow-right" aria-hidden="true"></i></span></a>
    </div>
    <div class="read_btn">
        <a href="deleteservice.php?service_id=<?php echo $display["service_id"];?>">Delete <span class="arrow_icon"><i class="fa fa-long-arrow-right" aria-hidden="true"></i></span></a>
    </div>
</div>
<style>
   .price_main {
    display: flex;
    gap: 10px; /* space between buttons */
}

.price_main .read_btn a {
    display: inline-block;
    padding: 6px 14px;   /* adjust button size */
    font-size: 14px;     /* smaller text */
    background: #2c3e50; /* button color */
    color: #fff;
    border-radius: 5px;
    text-decoration: none;
    transition: 0.3s;
    width: auto;         /* make width fit content */
}

.price_main .read_btn a:hover {
    background: #1abc9c;
    color: #fff;
}

   </style>
                  </div>
               </div>
            </div>

            <?php
              $i++;
              }
            
              ?>

          <!---  <div class="models_section_2">
               <div class="row">
                  <div class="col-md-6">
                     <h3 class="carolo_text"><span class="number_text">02</span> Software Repair</h3>
                     <p class="ullamco_text">At Lap.Co, we offer seamless software solutions to enhance your system's performance. From OS installations to virus removal and software troubleshooting, our team ensures your device runs smoothly and securely. Experience hassle-free computing with trusted service from Lap.Co.</p>
                     <div class="price_main">
                        <p class="price_text"><span style="color: #fc9d22;">Price</span> $30000.00</p>
                        <div class="read_btn"><a href="#">Read More<span class="arrow_icon"><i class="fa fa-long-arrow-right" aria-hidden="true"></i></span></a></div>
                     </div>
                  </div>
                  <div class="col-md-6">
                     <div class="models_img"><img src="images/bg5.png"></div>
                  </div>
               </div>
            </div>



            <div class="models_section_2">
               <div class="row">
                  <div class="col-md-6">
                     <div class="models_img"><img src="images/bg6.png"></div>
                  </div>
                  <div class="col-md-6">
                     <h3 class="carolo_text"><span class="number_text">03</span> Networking & Data Servicing</h3>
                     <p class="ullamco_text">At Lap.Co, we specialize in reliable network setup and secure data services. Whether it's configuring wireless connections or recovering lost data, our experts ensure smooth and safe digital experiences. Trust Lap.Co for efficient network support and data protection you can count on.</p>
                     <div class="price_main">
                        <p class="price_text"><span style="color: #fc9d22;">Price</span> $30000.00</p>
                        <div class="read_btn"><a href="#">Read More<span class="arrow_icon"><i class="fa fa-long-arrow-right" aria-hidden="true"></i></span></a></div>
                     </div>
                  </div>
               </div>

               --->

            </div>
         </div>
      </div>
      <!-- models section end -->
      <div class="choose_section_2">
            <div class="container">
               <div class="row">
                  <div class="col-lg-3 col-sm-6">
                     <h1 class="rated_text"><span class="padding_10"><img src="images/sati.png"></span>3700</h1>
                     <p class="house_text">Happy Customer</p>
                  </div>
                  <div class="col-lg-3 col-sm-6">
                     <h1 class="rated_text"><span class="padding_10"><img src="images/it.png"></span>5700</h1>
                     <p class="house_text">Hardware repair</p>
                  </div>
                  <div class="col-lg-3 col-sm-6">
                     <h1 class="rated_text"><span class="padding_10"><img src="images/software.png"></span>124</h1>
                     <p class="house_text">Software fix</p>
                  </div>
                  <div class="col-lg-3 col-sm-6">
                     <h1 class="rated_text"><span class="padding_10"><img src="images/data.png"></span>704</h1>
                     <p class="house_text">Data Recovery</p>
                  </div>
               </div>
            </div>
         </div>
      <!-- blog section start -->
      <div class="blog_section layout_padding">
         <div class="container">
            <div class="row">
               <div class="col-md-12">
                  <h1 class="blog_taital">FEATURED VEHICLES</h1>
               </div>
            </div>
            <div class="blog_section_2">
               <div class="row">
                  <div class="col-md-4">
                     <div class="blog_img"><img src="images/img-4.png"></div>
                     <div class="btn_main">
                        <div class="date_text"><a href="#">Price $ 40000.0</a></div>
                     </div>
                     <div class="blog_box">
                        <h3 class="blog_text">Voluptate</h3>
                        <p class="lorem_text">Commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum </p>
                     </div>
                     <div class="read_bt"><a href="#">Read More<span class="arrow_icon"><i class="fa fa-long-arrow-right" aria-hidden="true"></i></span></a></div>
                  </div>
                  <div class="col-md-4">
                     <div class="blog_img"><img src="images/img-5.png"></div>
                     <div class="btn_main">
                        <div class="date_text active"><a href="#">Price $ 40000.0</a></div>
                     </div>
                     <div class="blog_box">
                        <h3 class="blog_text">Voluptate</h3>
                        <p class="lorem_text">Commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum </p>
                     </div>
                     <div class="read_bt active"><a href="#">Read More<span class="arrow_icon"><i class="fa fa-long-arrow-right" aria-hidden="true"></i></span></a></div>
                  </div>
                  <div class="col-md-4">
                     <div class="blog_img"><img src="images/img-6.png"></div>
                     <div class="btn_main">
                        <div class="date_text"><a href="#">Price $ 40000.0</a></div>
                     </div>
                     <div class="blog_box">
                        <h3 class="blog_text">Voluptate</h3>
                        <p class="lorem_text">Commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum </p>
                     </div>
                     <div class="read_bt"><a href="#">Read More<span class="arrow_icon"><i class="fa fa-long-arrow-right" aria-hidden="true"></i></span></a></div>
                  </div>
               </div>
            </div>
         </div>
      </div>
      <!-- blog section end -->
      <!-- client section start -->
      <div class="client_section layout_padding">
         <div class="container">
            <div class="row">
               <div class="col-md-12">
                  <h1 class="client_taital">What Says Our Students</h1>
                  <p class="client_text">It is a long established fact that a reader will be distracted by the readable c</p>
               </div>
            </div>
            <div class="customer_section_2">
               <div class="container">
                  <div class="row">
                     <div class="col-md-12">
                        <div class="box_main">
                           <div class="customer_main">
                              <div class="customer_left">
                                 <div class="customer_img"><img src="images/client-img.png"></div>
                              </div>
                              <div class="customer_right">
                                 <h3 class="customer_name">DenoMark</h3>
                                 <p class="enim_text">anything embarrassing hidden in the middle of text. All the Lorem Ipsum generators on the Internet tend to repeat predefined chunks as necessary, making this the first true generator on the Internetanything embarrassing hidden in the middle of text. All the Lorem Ipsum generators on the Internet tend to repeat predefined chunks as necessary, making this the first true generator on the Internet</p>
                                 <div class="quick_icon"><img src="images/quick-icon.png"></div>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
      <!-- client section end -->
      <!-- contact section start -->
      <div class="contact_section layout_padding">
         <div class="container">
            <div class="row">
               <div class="col-md-12">
                  <h1 class="contact_taital">Get In Touch</h1>
               </div>
            </div>
            <div class="contact_section_2">
               <div class="mail_section map_form_container">
                  <form action="">
                  <input type="text" class="mail_text" placeholder="Name" name="Name">
                  <input type="text" class="mail_text" placeholder="Phone Number" name="Phone Number"> 
                  <input type="text" class="mail_text" placeholder="Email" name="Email">
                  <textarea class="massage-bt" placeholder="Massage" rows="5" id="comment" name="Massage"></textarea>
                  <div class="map_btn_main">
                     <div class="send_bt"><a href="#">Send Now</a></div>
                     <div class="map_bt"><a href="#" id="showMap">Map</a></div>
                  </div>
                  </form>
                  <div class="map_main map_container">
                     <div class="map-responsive">
                        <iframe src="https://www.google.com/maps/embed/v1/place?key=AIzaSyA0s1a7phLN0iaD6-UE7m4qP-z21pH0eSc&amp;q=Eiffel+Tower+Paris+France" width="600" height="368" frameborder="0" style="border:0; width: 100%;" allowfullscreen=""></iframe>
                         <div class="map_btn_main">
                           <div class="map_bt d-flex justify-content-center w-100 map_center"><a href="#" id="showForm">Form</a></div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
            <div class="location_main">
               <div class="location_text">
                  <ul>
                     <li><a href="#"><i class="fa fa-phone" aria-hidden="true"></i><span class="padding_left_15">(+71) 8522369417</span></a></li>
                     <li><a href="#"><i class="fa fa-envelope" aria-hidden="true"></i><span class="padding_left_15">demo@gmail.com</span></a></li>
                  </ul>
               </div>
            </div>
            <div class="social_icon">
               <ul>
                  <li><a href="#"><i class="fa fa-facebook" aria-hidden="true"></i></a></li>
                  <li><a href="#"><i class="fa fa-twitter" aria-hidden="true"></i></a></li>
                  <li><a href="#"><i class="fa fa-linkedin" aria-hidden="true"></i></a></li>
                  <li><a href="#"><i class="fa fa-instagram" aria-hidden="true"></i></a></li>
               </ul>
            </div>
         </div>
      </div>
      <!-- contact section end -->
      <!-- copyright section start -->
      <div class="copyright_section">
         <div class="container">
            <p class="copyright_text">2020 All Rights Reserved. Design by <a href="https://html.design">Free Html Templates</a>. DIstributed by <a href="https://themewagon.com" target="_blank">ThemeWagon</a></p>
         </div>
      </div>
      <!-- copyright section end -->
      <!-- Javascript files-->
      <script src="js/jquery.min.js"></script>
      <script src="js/popper.min.js"></script>
      <script src="js/bootstrap.bundle.min.js"></script>
      <script src="js/jquery-3.0.0.min.js"></script>
      <script src="js/plugin.js"></script>
      <!-- sidebar -->
      <script src="js/jquery.mCustomScrollbar.concat.min.js"></script>
      <script src="js/custom.js"></script>
   </body>
</html>
<?php
include('footer.php');
?>