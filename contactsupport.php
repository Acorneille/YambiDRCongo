<!DOCTYPE html>
<html lang="en">
	<head>
	  <meta charset="UTF-8" />
	  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
	  <title data-i18n="site_title"> YambiDRCongo - Book Your Trip </title>
	  <link rel="stylesheet" href="assets/css/styles.css" />
	  <script src="assets/script.js"></script>

	</head>

	<body>
	    <header>
		  <div class="header-top">
			<h1>YAMBIDRCONGO</h1>
			
			<div class="top-bar">			
				<form action="search.html" method="GET" class="search-form">
				  <input type="text" name="query" placeholder="Search hotel, restaurants or place..."  aria-label="Search" />
				  <button type="submit"  aria-label="Search"> search </button>
				</form>
				<div class="auth-buttons">
				  <a href="signin.html" class="btn-signin" data-i18n="nav_signin">Sign In</a>
				  <a href="signup.html" class="btn-signup" data-i18n="nav_signup">Sign Up</a>
				</div>

				<div class="language-switcher">
					<label for="language-select">🌐Language</label>
					<select id="language-select">
					  <option value="en">English</option>
					  <option value="fr">Français</option>
					  <option value="ar">العربية</option>
					  <option value="zh">中文</option>
					</select>
				</div>
			</div>	 
			<nav>
				<a href="index.html" data-i18n="nav_home">Home</a>
				<a href="hotels.html" data-i18n="nav_hotels">Hotels</a>
				<a href="transports.html" data-i18n="nav_transports">Transports</a>
				  
				<a href="flight.html" data-i18n="nav_flight">Flight</a>
				<a href="train.html" data-i18n="nav_train">Train</a>
				<a href="ride.html" data-i18n="nav_ride">Ride</a>
				<a href="boat.html" data-i18n="nav_boat">Boat</a>
				  
				<a href="restaurants.html" data-i18n="nav_restaurants">Restaurants & Bars</a>
				<a href="activities.html" data-i18n="nav_activities">Attractions & Tours</a>
				<a href="contact.html" data-i18n="nav_contact">Contact Support</a>
			</nav>
		  </div>
		</header>
		
		<!--Floating barner /for advertisements -->
		<div class="hero-banner-wrapper">
		  <section class="hero">
			<h2 data-i18n="hero_title">Discover DR Congo local Adventure</h2>
			<p data-i18n="hero_subtitle">Book hotels and enjoy unforgettable experiences around the DR CONGO</p>
			<a href="hotel-list.html">
				<button data-i18n="book_now">Book Now</button>
			</a>
		  </section>

		  <div class="floating-banner">
			<div class="banner-track">
			  <img src="images/galopeuncheval.jpg" alt="Mountains" />
			  <img src="images/gomared.jpg" alt="Mountains" />
			  <img src="images/restin.jpg" alt="Mountains" />
			  <img src="images/Tanganyikisland.jpg" alt="Mountains" />
			  
			  <img src="images/pulmankin.jpg" alt="Hotel" />
			  <img src="images/acordl'shi.jpg" alt="Hotel" />
			  <img src="images/mbjmayi1.jpg" alt="Hotel" />
			  <img src="images/kindu1.jpg" alt="Hotel" />
			  
			  <img src="images/Muandakcentral.jpg" alt="Beach" />
			  <img src="images/tangplage1.jpg" alt="Beach" />
			  <img src="images/plageklm.png" alt="Beach" />
			  <img src="images/lodge1.jpg" alt="Beach" />
			  
			  <img src="images/pirogue.jpg" alt="Tourism" />
			  <img src="images/moanda.jpg" alt="Tourism" />
			  <img src="images/kisangani1.jpg" alt="Tourism" />
			  <img src="images/tgnyikaplg.jpg" alt="Tourism" /> 
			  
			  <img src="images/pulmankin.jpg" alt="Hotel" />
			  <img src="images/acordl'shi.jpg" alt="Hotel" />
			  <img src="images/mbjmayi1.jpg" alt="Hotel" />
			  <img src="images/kindu1.jpg" alt="Hotel" />
			  
			  <img src="images/Muandakcentral.jpg" alt="Beach" />
			  <img src="images/tangplage1.jpg" alt="Beach" />
			  <img src="images/plageklm.png" alt="Beach" />
			  <img src="images/vuedelaplage.jpg" alt="Beach" />
			  
			  <img src="images/tanzatanganyika.jpg" alt="Tourism" />
			  <img src="images/moanda.jpg" alt="Tourism" />
			  <img src="images/kisangani1.jpg" alt="Tourism" />
			  <img src="images/leplagecalme.jpg" alt="Tourism" />
			  
			  <img src="images/galopeuncheval.jpg" alt="Mountains" />
			  <img src="images/gomared.jpg" alt="Mountains" />
			  <img src="images/restin.jpg" alt="Mountains" />
			  <img src="images/longplage.jpg" alt="Mountains" />
			</div>
		  </div>
		</div>

<!-- Contact-us section-->

<section id="contact-page">
  <h2>Contact Us</h2>
  <p>If you have questions, need support, or are interested in partnering with YambiDRCongo, please reach out using the form below.</p>

  <form id="contact-form">
    <div class="form-group">
      <label for="name">Your Name:</label>
      <input type="text" id="name" name="name" required />
    </div>

    <div class="form-group">
      <label for="email">Your Email:</label>
      <input type="email" id="email" name="email" required />
    </div>

    <div class="form-group">
      <label for="subject">Subject:</label>
      <select id="subject" name="subject" required>
        <option value="">Choose a topic</option>
        <option value="support">Customer Support</option>
        <option value="partnership">Business Partnership</option>
        <option value="feedback">General Feedback</option>
      </select>
    </div>

    <div class="form-group">
      <label for="message">Your Message:</label>
      <textarea id="message" name="message" rows="5" required></textarea>
    </div>

    <div class="button-row">
      <button type="submit">Send Message</button>
    </div>
  </form>
</section>
<!-- footer -->
 <footer>
  <div class="footer-container">
    <div class="footer-column">
      <h4>Contact Us</h4>
	  <p>Email <a href="mailto:info@yambidrcongo.com">info@yambidrcongo.com</a></p>
	  <p>Phone: +243-81-123-4567</p>
    </div>

    <div class="footer-column">
      <h4>Quick Links</h4>
      <ul>
        <li><a href="#hotels">Hotels</a></li>		
		<li><a href="#flight">Flight</a></li>
	    <li><a href="#Bus">Bus</a></li>
	    <li><a href="#boat">Boat</a></li>
		<li><a href="#Restaurants"> Restaurants & Bars</a><li>
		<li><a href="#activities">Atractions & Tours </a></li>
        <li><a href="#contact">Contact</a></li>
      </ul>
    </div>

    <div class="footer-column">
      <h4>Our Partners</h4>
      <ul>
        <li>Booking.com</li>
		<li>Trip.com</li>
        <li>RDC Coeur D'Afrique</li>
        <li>Minister du Tourisme RDC</li>		
      </ul>
    </div>
  </div>
	<div class="footer-bottom">
		<p> All rights reserved.</p>
		<p> Actual Business and Technology Company</p>
		<p> Website <a href ="https//abtc.com"> www.abtc.com </a></p> 
		<p> Email <a href="mailto:info@abtc.com">info@abtc.com</a></p>
		
		<p>&copy; 2025 abtc</p>
	</div>
  </footer>
</body>
</html>
<script src="translate.js"></script>
