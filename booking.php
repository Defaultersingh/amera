
<!DOCTYPE html>
<html lang="en"><head>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Agra Tour Packages | Amera Taj Trip</title>
  <link rel="shortcut icon" href="images/favicon.png" type="image/x-icon" />


    
    <meta name="description" content="Welcome to Amera Taj Trip! Agra Tours- We provide King Queen Package (Taj Mahal & Emporium), Royal Package (Taj Mahal, Agra Fort & Emporium), Multi Royal Package ( Taj Mahal, Agra Fort, Fatehpur Sikri & Emporium) and Individual Package (Sikandra, Etemadualla (Baby Taj) & Mehtab Bagh)."/>
<meta name="keywords" content="Amera Taj Trip, agra tour packages, taj mahal tour, same day agra tour"/>


<meta name="robots" content="index, follow"/>
<link rel="canonical" href="http://ameratajtrip.in/"/>


    
<meta property="og:locale" content="en_US"/>  
<meta property="og:url" content="http://ameratajtrip.in/"/>
<meta property="og:type" content="website"/>
<meta property="og:title" content="Amera Taj Trip | Agra Tour Packages | Taj Mahal Tour | Same Day Agra Tour "/>
<meta property="og:description" content="Welcome to Amera Taj Trip! Agra Tours- We provide King Queen Package (Taj Mahal & Emporium), Royal Package (Taj Mahal, Agra Fort & Emporium), Multi Royal Package ( Taj Mahal, Agra Fort, Fatehpur Sikri & Emporium) and Individual Package (Sikandra, Etemadualla (Baby Taj) & Mehtab Bagh)."/>
<meta property="og:image" content="http://ameratajtrip.in/images/fbpic.jpg"/>
<meta property="og:site_name" content="Amera Taj Trip"/> 



  <link rel="stylesheet" href="css/bootstrap.css" type="text/css"/>
    <link rel="stylesheet" href="css/main.css"/>

<!--nav-->
 <link rel="stylesheet" href="css/navi.css">
  <script src="js/jquery-latest.min.js" ></script>
   <script src="script.js"></script>    
<!--nav-->


    <link rel="stylesheet" href="css/gal.css"/>



</head>
<body>

<div class="header">
<div class=" container-fluid">
<div class=" wow fadeInDown animated animated" data-wow-delay="0.2s" style="visibility: visible; animation-delay: 0.2s; animation-name: fadeInDown;">

<div class="col-lg-8 col-md-6 col-sm-5  col-xs-12 tc">
<div class="fl2"><a href="https://www.facebook.com/Amera-Taj-Trip-698525953832423/?modal=admin_todo_tour" target="_blank"><img src="images/fb.png" class="img-responsive img-rounded" alt="Trip Advisor"></a></div>
<div class="booka"> <span class="glyphicon glyphicon-envelope ich"> </span></div>
<div class="appointment"><span> <a href="mailto:amertajtrip@gmail.com" target="_blank" class="ml">ameratajtrip@gmail.com</a></span></div>
</div>



<div class="col-lg-4 col-md-6 col-sm-7 col-xs-12 tc">
<div class="booka"> <span class="glyphicon glyphicon-earphone ich"> </span></div>
<div class="appointment">  <span >Call Us  (+91) 8979031278, 8126965637</span></div>




</div>

</div>


</div>
</div>

<div class=" container-fluid"><div class="row">
<div class="col-lg-4 col-md-3 col-sm-4 col-xs-12 tc">

<a href="index.html"><img src="images/logo.png" class="img-responsive fdf" alt="Inaya Tour and Travels"></a></div>


<div class="col-lg-8 col-md-9 col-sm-8 col-xs-12 gm">

<div id='cssmenu'>
<ul>
   <li><a href='index.html'><span class="glyphicon glyphicon-home hm" style=" color: #efb901!important;"></span></a></li>
    <li class='active has-sub'><a href='#'><span>	Tour Packages</span></a>
            <ul>
               <li><a href='king-queen-paackage.html'><span>King Queen Package</span></a>
               
            </li>
               <li><a href='royal-package.html'><span>Royal Package</span></a>
              </li>
                              <li ><a href='multi-royal-package.html'><span>Multi Royal Package</span></a>
                             </li>
                              <li ><a href='individual-package.html'><span>Individual Package</span></a>
                             </li>
            </ul>
         </li>
         <li><a href='attractions.html'>Attractions</a></li>
         <li><a href='agra-market.html'>Agra Market</a></li>
          <li><a href='plan-your-trip.html'>Plan Your Trip</a></li>
<li><a href='book-tour.html'>Book Tour</a></li>
   
            <li class='last'><a href='gallery.html' ><span>Gallery</span></a></li>
   <li class='last'><a href='contact.html'><span>Contact</span></a></li>


</ul>
</div>
</div>

</div></div>




<div class="container-fluid"><div class="row">
<img src="images/same-day-agra.jpg" class="img-responsive mg" alt="banner">
</div></div>



<?php
extract($_POST);

$to = "ameratajtrip@gmail.com";
$subject = "Amera Taj Trip Booking Form.";
$msg = "<html>
<head>
<title>Booking form</title>
</head>

<body>

<table cellspacing=\"4\" cellpadding=\"4\" border=\"1\" align=\"center\">
  
  <tr>
  <td align=\"center\">Name</td>
  <td align=\"center\"> $name</td>
   </tr>
   
  
   
 
   <tr>
  <td align=\"center\">Email</td>
  <td align=\"center\">$email</td>
  </tr>
   <tr>
  <td align=\"center\">Phone</td>
  <td align=\"center\">$phone</td>
  </tr>
  <tr>
  <td align=\"center\">Adult</td>
  <td align=\"center\">$adult</td>
  </tr>
  <tr>
  <td align=\"center\">Children</td>
  <td align=\"center\">$children</td>
  </tr>
 
   <tr>
  <td align=\"center\">Date</td>
  <td align=\"center\">$date</td>
  </tr>
   <tr>
  <td align=\"center\">Tour Name</td>
  <td align=\"center\">$stour</td>
  </tr>
  
   <tr>
  <td align=\"center\">Query</td>
  <td align=\"center\">$query</td>
  </tr>
  

  
</table>
</body>
</html>";

// Make sure to escape quotes

$headers  = 'MIME-Version: 1.0' . "\r\n";
$headers .= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";
$headers .= 'From: Travel Query  <support@ameratajtrip.in>' . "\r\n";

mail($to, $subject, $msg, $headers);

?>





<div class="container"> 

<div class="bkk"> "Thank You for your email, we will contact you soon..."</div>

<div class=" text-center">
<img src="images/thanq.jpg" class="img-responsive fd">
            
            </div>
            
            </div>


<div class="text-center mb4"><img src="images/divider.png" class="img-responsive fd" alt="line"></div>
<div class="container-fluid gall"><p>Glimps of Agra </p></div>

<div class="container-fluid"><div class=" row">


<!--/products-->
	<div id="products">	
		   
			<ul id="flexiselDemo3">
				<li>
					<div class="biseller-column">
					<a class="lightbox" href="#goofy">
								   <img src="images/gal1.jpg" class="img-responsive"/>
								</a> 
								<div class="lightbox-target" id="goofy">
									  <img src="images/gal1.jpg" class="img-responsive"/>
							<a class="lightbox-close" href="#"> </a>

									<div class="clearfix"> </div>
								</div>
					</div>
				</li>
				<li>
					<div class="biseller-column">
					<a class="lightbox" href="#goofy2">
								  <img src="images/gal2.jpg"/>
								</a> 
								<div class="lightbox-target" id="goofy2">
									  <img src="images/gal2.jpg"/>
								   <a class="lightbox-close" href="#"> </a>

									<div class="clearfix"> </div>
								</div>
					</div>
				</li>
				<li>
					<div class="biseller-column">
					<a class="lightbox" href="#goofy3">
								  <img src="images/gal3.jpg"/>
								</a> 
								<div class="lightbox-target" id="goofy3">
									  <img src="images/gal3.jpg"/>
								   <a class="lightbox-close" href="#"> </a>

									<div class="clearfix"> </div>
								</div>
					</div>
				</li>
				<li>
					<div class="biseller-column">
					<a class="lightbox" href="#goofy4">
								    <img src="images/gal4.jpg"/>
								</a> 
								<div class="lightbox-target" id="goofy4">
									<img src="images/gal4.jpg"/>
								   <a class="lightbox-close" href="#"> </a>

									<div class="clearfix"> </div>
								</div>
					</div>
				</li>
				<li>
					<div class="biseller-column">
					<a class="lightbox" href="#goofy5">
								  <img src="images/gal5.jpg"/>
								</a> 
								<div class="lightbox-target" id="goofy5">
									  <img src="images/gal5.jpg"/>
								   <a class="lightbox-close" href="#"> </a>

									<div class="clearfix"> </div>
								</div>
					</div>
				</li>
                <li>
					<div class="biseller-column">
					<a class="lightbox" href="#goofy5">
								  <img src="images/gal6.jpg"/>
								</a> 
								<div class="lightbox-target" id="goofy5">
									  <img src="images/gal6.jpg"/>
								   <a class="lightbox-close" href="#"> </a>

									<div class="clearfix"> </div>
								</div>
					</div>
				</li>
                <li>
					<div class="biseller-column">
					<a class="lightbox" href="#goofy5">
								  <img src="images/gal7.jpg"/>
								</a> 
								<div class="lightbox-target" id="goofy5">
									  <img src="images/gal7.jpg"/>
								   <a class="lightbox-close" href="#"> </a>

									<div class="clearfix"> </div>
								</div>
					</div>
				</li>
                 <li>
					<div class="biseller-column">
					<a class="lightbox" href="#goofy5">
								  <img src="images/gal8.jpg"/>
								</a> 
								<div class="lightbox-target" id="goofy5">
									  <img src="images/gal8.jpg"/>
								   <a class="lightbox-close" href="#"> </a>

									<div class="clearfix"> </div>
								</div>
					</div>
				</li>
				
	     	</ul>
			</div>
			<script type="text/javascript">
				 $(window).load(function() {
					$("#flexiselDemo3").flexisel({
						visibleItems:4,
						animationSpeed: 1000,
						autoPlay: true,
						autoPlaySpeed: 3000,    		
						pauseOnHover: true,
						enableResponsiveBreakpoints: true,
				    	responsiveBreakpoints: { 
				    		portrait: { 
				    			changePoint:480,
				    			visibleItems:3
				    		}, 
				    		landscape: { 
				    			changePoint:640,
				    			visibleItems:3
				    		},
				    		tablet: { 
				    			changePoint:768,
				    			visibleItems:3
				    		}
				    	}
				    });
				    
				});
			   </script>
			</div>   
		</div>
	</div>   
</div>




	
		</div>




<div class="container-fluid gall"><p>&nbsp;</p></div>





<div class="container-fluid mfotter">


<div class=" wow fadeInDown animated animated animated animated animated" data-wow-delay="0.2s" style="visibility: visible; animation-delay: 0.6s; animation-name: fadeInDown;">

<div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 ta"><h3>Get In Touch</h3>
<p><span style="    color: #ffffff!important;  font-size:18px;"><a href="index.html" style="color:#FFF;">Amera Taj Trip </a></span><br>


<span class="glyphicon glyphicon-earphone ich2"> </span>
(+91) 8979031278, 8126965637 <br>

 <span class="glyphicon glyphicon-envelope ich2"> </span>
<a href="mailto:ameratajtrip@gmil.com" target="_blank" class="ml">	ameratajtrip@gmail.com</a><br>
</p></div>

</div>

<div class=" wow fadeInDown animated animated animated animated animated" data-wow-delay="0.4s" style="visibility: visible; animation-delay: 0.4s; animation-name: fadeInDown;">

<div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 ta"><h3>Quick Links</h3>
<ul>
<li> <span class="glyphicon glyphicon-menu-right ich4"> </span> <a href="attractions.html">Attractions</a> </li>
<li> <span class="glyphicon glyphicon-menu-right ich4"> </span> <a href="agra-market.html">Agra Market</a> </li>
<li> <span class="glyphicon glyphicon-menu-right ich4"> </span> <a href="gallery.html">Photo Gallery</a></li>
<li> <span class="glyphicon glyphicon-menu-right ich4"> </span> <a href="contact.html">Contact us</a></li>

</ul>
</div></div>

<div class=" wow fadeInDown animated animated animated animated animated" data-wow-delay="0.6s" style="visibility: visible; animation-delay: 0.6s; animation-name: fadeInDown;">

<div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 ta"><h3>Tour Packages</h3>
<ul>
<li> <span class="glyphicon glyphicon-menu-right ich4"> </span> <a href="king-queen-paackage.html">King Queen Package</a> </li>
<li> <span class="glyphicon glyphicon-menu-right ich4"> </span> <a href="royal-package.html">Royal Package </a></li>
<li> <span class="glyphicon glyphicon-menu-right ich4"> </span> <a href="multi-royal-package.html">Multi Royal Package</a> </li>
<li> <span class="glyphicon glyphicon-menu-right ich4"> </span> <a href="individual-package.html">Individual Package </a></li>

</ul>
</div></div>


<div class=" wow fadeInDown animated animated animated animated animated" data-wow-delay="0.8s" style="visibility: visible; animation-delay: 0.8s; animation-name: fadeInDown;">
<div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 ta"><h3>Reach us</h3> <div class="icons">
<div class="sicon"><a href="https://www.facebook.com/Amera-Taj-Trip-698525953832423/?modal=admin_todo_tour" target="_blank"><img src="images/facebook.png" class="img-responsive" alt="Facebook"></a></div>
<div class="sicon"><a href="mailto:amertajtrip@gmail.com" target="_blank"><img src="images/mail.png" class="img-responsive" alt="Insta"></a></div>
</div></div>

</div>


</div>


<div class="clearfix"></div>
<div class="container-fluid fotter">
<div class="container">
<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 text-center"><div class="row">
<p>&copy; 2018 |  Amera Taj Trip<br>
</p></div></div>
</div></div>




		<script src="js/jquery.min.js"></script>

<script src="js/bootstrap.min.js"></script>

<!--	<script src="js/slider.js"></script>
	<script src="js/script.js"></script>

-->



			   <script type="text/javascript" src="js/jquery.flexisel.js"></script>




    

<script>
									$(document).ready(function() {
										/*
										var defaults = {
								  			containerID: 'toTop', // fading element id
											containerHoverID: 'toTopHover', // fading element hover id
											scrollSpeed: 1200,
											easingType: 'linear' 
								 		};
										*/
										
										$().UItoTop({ easingType: 'easeOutQuart' });
										
									});
								</script>
			<div class="text-center">	<a href="#" id="toTop" style="display: inline-block;" title="Go To Top"> <span id="toTopHover" style="opacity: 1;"> </span></a></div>

	<script src="js/move-top.js"></script>
    
          


    <!--strat-date-piker-->
							<link rel="stylesheet" href="css/jquery-ui.css" />
							<script src="js/jquery-ui.js"></script>
							  <script>
									  $(function() {
										$( "#datepicker,#datepicker1" ).datepicker();
									  });
							  </script>
						<!--/End-date-piker-->



</body>
</html>