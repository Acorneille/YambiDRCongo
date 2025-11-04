<?php
session_start();

// Optional: Retrieve session data if available
$name = $_SESSION['name'] ?? null;
$alerts = $_SESSION['alerts'] ?? [];
$active_form = $_SESSION['active_form'] ?? ''; // 'login' or 'register'
$current_page = basename($_SERVER['PHP_SELF']); // e.g., 'index.php'

// Dynamic Nav links

$nav_links = [
  ['href' => 'index.php',        'label' => 'Home',               'data_i18n' => 'nav_home'],
  ['href' => 'hotels.php',       'label' => 'Hotels',             'data_i18n' => 'nav_hotels'],
  ['href' => 'flights.php',       'label' => 'Flights',             'data_i18n' => 'nav_flight'],
  ['href' => 'trains.php',        'label' => 'Trains',              'data_i18n' => 'nav_train'],
  ['href' => 'ride.php',         'label' => 'Ride',               'data_i18n' => 'nav_ride'],
  ['href' => 'boats.php',         'label' => 'Boats',               'data_i18n' => 'nav_boat'],
  ['href' => 'rent.php',         'label' => 'Houses & Appartements','data_i18n' => 'nav_rent'],
  ['href' => 'restaurants.php',  'label' => 'Restaurants & Bars', 'data_i18n' => 'nav_restaurants'],
  ['href' => 'activities.php',   'label' => 'Attractions & Tours','data_i18n' => 'nav_activities'],
  ['href' => 'contact.php',      'label' => 'Contact',            'data_i18n' => 'nav_contact'],
];
// floating barner image from section Hero content (can be localized or pulled from a database)
$hero_title = "Discover DR Congo local Adventure";
$hero_subtitle = "Book hotels and enjoy unforgettable experiences around the DR CONGO";
$book_link = "hotel-list.php"; // assuming dynamic PHP pages

// Banner images grouped by category
$banner_images = [
  'Hotel' => [
    "pulmankin.jpg", "acordl'shi.jpg", "mbjmayi1.jpg", "kindu1.jpg",
    "pulmankin.jpg", "acordl'shi.jpg", "mbjmayi1.jpg", "kindu1.jpg"
  ],
  'Mountains' => [
    'galopeuncheval.jpg', 'gomared.jpg', 'restin.jpg', 'Tanganyikisland.jpg',
    'galopeuncheval.jpg', 'gomared.jpg', 'restin.jpg', 'longplage.jpg'
  ],
  'Hotel' => [
    "pulmankin.jpg", "acordl'shi.jpg", "mbjmayi1.jpg", "kindu1.jpg",
    "pulmankin.jpg", "acordl'shi.jpg", "mbjmayi1.jpg", "kindu1.jpg"
  ],
  'Beach' => [
    "Muandakcentral.jpg", "tangplage1.jpg", "plageklm.png", "lodge1.jpg",
    "Muandakcentral.jpg", "tangplage1.jpg", "plageklm.png", "vuedelaplage.jpg"
  ],
  'Tourism' => [
    "pirogue.jpg", "moanda.jpg", "kisangani1.jpg", "tgnyikaplg.jpg",
    "tanzatanganyika.jpg", "moanda.jpg", "kisangani1.jpg", "leplagecalme.jpg"
  ]
];

$hotels = [
  ['image' => 'pulmankin.jpg', 'description' => 'Luxury Hotel in Kinshasa'],
  ['image' => "acordl'shi.jpg", 'description' => 'Luxury Hotel in Lubumbashi'],
  ['image' => 'mbjmayi1.jpg', 'description' => 'Luxury Hotel in Mbujimayi'],
  ['image' => 'kolwezilodge1.jpg', 'description' => 'Luxury Hotel in Lualaba'],
  ['image' => 'hoteltcham1.jpg', 'description' => 'Beach Resort in Kalemie'],
  ['image' => 'moanda25.jpg', 'description' => 'Beach Resort in Moanda'],
  ['image' => 'kisangani1.jpg', 'description' => 'Congo River Tour in Kisangani'],
  ['image' => 'mountainehouse.jpg', 'description' => 'Mountain Retreat in Goma'],
  ['image' => 'espaces.jpg', 'description' => 'Safari Tour in Kindu'],
  ['image' => '3okapi.jpg', 'description' => 'Visit Okapi in Ituri/ Bunia'],
  // Add more entries as needed
];
?>
<!DOCTYPE html>
<html lang="en">
	<head>
		<meta charset="UTF-8" />
		<meta name="viewport" content="width=device-width, initial-scale=1.0" />
		<title data-i18n="site_title">YambiDRCongo - Book Your Trip</title>
		<!---------------------------Styles ------------------------------>
		<link rel="stylesheet" href="assets/css/styles.css" />
		<link href="https://cdn.boxicons.com/fonts/basic/boxicons.min.css" rel="stylesheet" /> <!--used for the iconec import from boxicon website-->

		<!---------------------------Scripts ------------------------------->
		<script src="assets/js/hotels.js" defer></script>
		<script src="assets/js/main.js" defer></script>
		<script src="assets/js/language.js" defer></script>
		<script src="assets/js/banner.js" defer></script>
		<script src="assets/js/gallery.js" defer></script>
	</head>

	<body>
	    <header>
			<a href="#" class="logo">Yambi.com</a>
			<div class="header-top">
			<h1>YAMBIDRCONGO</h1>

			<div class="top-bar">
				<form action="search.html" method="GET" class="search-form">
				  <input type="text" name="query" placeholder="Search hotel, restaurants or place..." aria-label="Search" />
				  <button type="submit" class="search" aria-label="Search">Search</button>
				</form>

				<div class="user-auth">
					<?php if (!empty($name)): ?>
					<div class="profile-box">
						<div class="avatar-circle"><?= strtoupper(htmlspecialchars($name[0])); ?></div>
						<div class="dropdown">
							<a href="#">My Account</a>
							<a href="logout.php">Logout</a>
						</div>
					</div>
						<?php else: ?>
							<button type="button" class="login-btn-modal">Login</button>
						<?php endif; ?>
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
				<?php foreach ($nav_links as $link): ?>
					<a href="<?= htmlspecialchars($link['href']); ?>"
					data-i18n="<?= htmlspecialchars($link['data_i18n']); ?>"
					class="<?= $current_page === $link['href'] ? 'active' : ''; ?>">
					<?= htmlspecialchars($link['label']); ?>
					</a>
				<?php endforeach; ?>				
			</nav>
		</div>
	</header>
		
	<!------------------------------------Floating barner /for advertisements -------------------------------->
		<section class="hero-float">
			<div class="hero-banner-wrapper">
				<section class="hero">
					<h2 data-i18n="hero_title"><?= htmlspecialchars($hero_title); ?></h2>
					<p data-i18n="hero_subtitle"><?= htmlspecialchars($hero_subtitle); ?></p>
					<a href="<?= htmlspecialchars($book_link); ?>">
						<button data-i18n="book_now">Book Now</button>
					</a>
				</section>

				<div class="floating-banner">
					<div class="banner-track">
						<?php foreach ($banner_images as $alt => $images): ?>
							<?php foreach ($images as $img): ?>
								<img src="images/<?= htmlspecialchars($img); ?>" alt="<?= htmlspecialchars($alt); ?>" />
							<?php endforeach; ?>
						<?php endforeach; ?>
					</div>
				</div>
		    </div>
		</section></br>

	<!------------------------------------------hey user and auth section --------------------------------------------------------->
	
	<section class="register-container">

		<!-- 🔔 Alert Messages -->
		<?php if (!empty($alerts)): ?>
			<div class="alert-box">
				<?php foreach ($alerts as $alert): ?>
				<div class="alert <?= htmlspecialchars($alert['type']); ?>">
				  <i class="bx <?= $alert['type'] === 'success' ? 'bxs-check-circle' : 'bxs-error' ?>"></i>
				  <span><?= htmlspecialchars($alert['message']); ?></span>
				</div>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>

		<!-- 🔐 Login Form -->
		<div class="form-box login" id="login-form" style="display: block;">
			<h2>Login</h2>
			<form class="custom-login-form" action="auth_process.php" method="POST">
				<div class="form-group">
					<label for="login_email">Email</label>
					<input type="email" id="login_email" name="email" placeholder="Email" required>
				</div>

				<div class="form-group">
					<label for="login_password">Password</label>
					<input type="password" id="login_password" name="password" placeholder="Password" required>
				</div>
				
				<button type="submit" name="login_btn" class="btn" aria-label="Login">Login</button>
					<p>Don't have an account? <a href="#" onclick="toggleForms('register')">Register here</a></p>
			</form>
		</div>

		<!-- 📝 Registration Form -->
		<form class="custom-register-form" id="register-form" action="register_process.php" method="POST" style="display: none;">
		  <h2>Register</h2>

		  <div class="form-group">
			<label for="name">Name</label>
			<input type="text" id="name" name="name" required>
		  </div>

		  <div class="form-group">
			<label for="email">Email</label>
			<input type="email" id="email" name="email" required>
		  </div>

		  <div class="form-group">
			<label for="password">Password</label>
			<input type="password" id="password" name="password" required>
		  </div>

		  <div class="form-group">
			<label for="traveler_phone">Phone Number</label>
			<input type="text" id="traveler_phone" name="traveler_phone">
		  </div>

		  <div class="form-group">
			<label for="passport_id">Passport or ID Number</label>
			<input type="text" id="passport_id" name="passport_id">
		  </div>

		  <div class="form-group">
			<label for="passport_upload">Upload Passport or ID</label>
			<input type="file" id="passport_upload" name="passport_upload" accept=".jpg,.jpeg,.png,.pdf">
		  </div>

		  <!-- Payment Method Selection -->
		  <div class="form-group">
			<label for="payment_method">Preferred Payment Method</label>
			<select id="payment_method" name="payment_method" onchange="togglePaymentFields()" required>
			  <option value="">-- Select --</option>
			  <option value="bankcard">Bank Card</option>
			  <option value="paypal">PayPal</option>
			  <option value="mobilemoney">Mobile Money</option>
			</select>
		  </div>

		  <!-- Bank Card Fields -->
		  <div id="bankcard-fields" style="display: none;">
			<div class="form-group">
			  <label for="card_number">Card Number</label>
			  <input type="text" id="card_number" name="card_number">
			</div>
			<div class="form-group">
			  <label for="card_expiry">Expiry Date</label>
			  <input type="text" id="card_expiry" name="card_expiry" placeholder="MM/YY">
			</div>
			<div class="form-group">
			  <label for="card_cvc">CVC</label>
			  <input type="text" id="card_cvc" name="card_cvc">
			</div>
		  </div>

		  <!-- PayPal Fields -->
		  <div id="paypal-fields" style="display: none;">
			<div class="form-group">
			  <label for="paypal_email">PayPal Email</label>
			  <input type="email" id="paypal_email" name="paypal_email">
			</div>
		  </div>

		  <!-- Mobile Money Fields -->
		  <div id="mobilemoney-fields" style="display: none;">
			<div class="form-group">
			  <label for="mobile_money_number">Mobile Money Number</label>
			  <input type="text" id="mobile_money_number" name="mobile_money_number">
			</div>
			<div class="form-group">
			  <label for="mobile_money_provider">Provider</label>
			  <input type="text" id="mobile_money_provider" name="mobile_money_provider">
			</div>
		  </div>

		  <button type="submit" name="register_btn" class="btn-register">Register</button>

		  <p>Already have an account? <a href="#" onclick="toggleForms('login')">Login here</a></p>

		  <p class="partner-invite">
			Interested in becoming a partner and listing your services on Yambi.com? 
			<a href="vendor-landing.html">Click here to get started</a>.
		  </p>
		</form>

		<!-- 🔧 JavaScript -->
		<script>
			function toggleForms(form) {
				document.getElementById('login-form').style.display = form === 'login' ? 'block' : 'none';
				document.getElementById('register-form').style.display = form === 'register' ? 'block' : 'none';
			  }

			  function togglePaymentFields() {
				const method = document.getElementById("payment_method").value;

				document.getElementById("bankcard-fields").style.display = method === "bankcard" ? "block" : "none";
				document.getElementById("paypal-fields").style.display = method === "paypal" ? "block" : "none";
				document.getElementById("mobilemoney-fields").style.display = method === "mobilemoney" ? "block" : "none";
			  }
		</script>

		<noscript>
			<p>Please enable JavaScript to use the login and registration forms.</p>
		</noscript>

	</section>

	<!------------------------------------------------- footer--------------------------------------------->
		<footer>
		  <div class="footer-container">
			<div class="footer-column">
			  <h4 data-i18n="footer_contact">Contact Us</h4>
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