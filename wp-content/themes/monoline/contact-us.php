<?php
/*
Template Name: Contact Us Page
*/
?>

<?php get_header(); ?>							
		
		<!-- START SECTION TOP -->
		<section class="section-top section-top-video">
			<video class="section-top-bg-video" autoplay muted loop playsinline>
				<source src="<?php echo site_url(); ?>/wp-content/uploads/2026/04/WhatsApp-Video-2026-04-28-at-16.47.32.mp4" type="video/mp4">
			</video>
			<div class="container">
				<div class="row">
				  <div class="col-lg-12 col-sm-12 col-xs-12 text-center">
					<div class="section-top-title">
						<h1>Contact us</h1>		
					</div>
				  </div><!--- END COL -->				  
				</div><!--- END ROW -->
			</div><!--- END CONTAINER -->
		</section>
		<!-- END SECTION TOP -->

		<!-- CONTACT -->
		<div id="contact" class="contact_area section-padding">
			<div class="container">
				<div class="section-title text-center">
					<h2 class="section-title-white">Get in touch.</h2>
					<p class="section-title-white">It is a long established fact that a reader will be distracted by the readable content of a page when looking at its layout.</p>
				</div>				
				<div class="row">					
					<div class="offset-lg-1 col-lg-10 col-sm-12 col-xs-12 text-center wow fadeInUp" data-wow-duration="1s" data-wow-delay="0.2s" data-wow-offset="0">
						<div class="contact">
							<?php echo do_shortcode('[contact-form-7 id="69fcfdd" title="Contact form 1"]'); ?>
						</div>
					</div><!-- END COL  -->					
				</div><!-- END ROW -->				
			</div><!--- END CONTAINER -->
		</div>
		<!-- END CONTACT -->	
		 
		<!-- START MAP -->
		<div class="map">
			<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3536.857328046826!2d153.0179205!3d-27.566938!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x6b91455ee17d017f%3A0x3601c4a37228376c!2s4%20Glenister%20St%2C%20Archerfield%20QLD%204108%2C%20Australia!5e0!3m2!1sen!2sin!4v1778053709822!5m2!1sen!2sin" width="800" height="600" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
		</div>	
		<!-- START MAP -->		

				<!-- START ADDRESS -->
		<section class="address_area section-padding">
			<div class="container">
				<div class="row">
				  <div class="col-lg-4 col-sm-4 col-xs-12 text-center">
					<div class="single_address">
						<h4>Address</h4>
						<p class="mr_20">4 Glenister St, Archerfield QLD 4108</p>
						<!-- <p><a href="tel:415 256 365">0470460175</a></p>
						<p><a href="mailto:">admin@monoline.com</a></p> -->
					</div>
				  </div><!--- END COL -->
				  <div class="col-lg-4 col-sm-4 col-xs-12 text-center">
					<div class="single_address">
						<h4>Phone Number</h4>
						<!-- <p class="mr_20">E 49th St Los Angeles, <br /> California(CA), 90011</p> -->
						<p><a href="tel:415 256 365">0470460175</a></p>
						<!-- <p><a href="mailto:">support@monoline.com</a></p> -->
					</div>
				  </div><!--- END COL -->
				  <div class="col-lg-4 col-sm-4 col-xs-12 text-center">
					<div class="single_address">
						<h4>Email Address</h4>
						<!-- <p class="mr_20">61 Rudden Ave San <br />Francisco, California</p>
						<p><a href="tel:415 256 365">+415 256 365</a></p> -->
						<p>
							<a href="mailto:">Mickysingh.info@gmail.com</a>
							<!-- <a href="mailto:">topshelfbrisbane.com.au</a> -->
					    </p>
					</div>
				  </div><!--- END COL -->				  
				</div><!--- END ROW -->
			</div><!--- END CONTAINER -->
		</section>
		<!-- END ADDRESS -->
		
<?php get_footer(); ?>