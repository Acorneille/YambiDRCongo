<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Auth state
$userLoggedIn = isset($_SESSION['vendor_id']);
$vendorName = $_SESSION['vendor_name'] ?? '';
$firstLetter = $userLoggedIn ? strtoupper(substr($vendorName, 0, 1)) : '';

// UI state
$name = $_SESSION['name'] ?? null;
$alerts = $_SESSION['alerts'] ?? [];
$active_form = $_SESSION['active_form'] ?? '';
$current_page = basename($_SERVER['PHP_SELF']);

// Navigation links
$nav_links = [
  ['href' => 'index.php',        'label' => '🏠 Home',               			'data_i18n' => 'nav_home'],
  ['href' => 'hotels.php',       'label' => '🏨 Hotels',             			'data_i18n' => 'nav_hotels'],
  ['href' => 'flights.php',      'label' => '✈️ Flights',            			'data_i18n' => 'nav_flight'],
  ['href' => 'trains.php',       'label' => '🚆 Trains',             			'data_i18n' => 'nav_train'],
  ['href' => 'ride.php',         'label' => '🚖 Ride',               			'data_i18n' => 'nav_ride'],
  ['href' => 'boats.php',        'label' => '🛥️ Boats',              			'data_i18n' => 'nav_boat'],
  ['href' => 'rent.php',         'label' => '🏘️ Rent Houses & Appartements',	'data_i18n' => 'nav_rent'],
  ['href' => 'restaurants.php',  'label' => '🍽️ Restaurants & Bars', 			'data_i18n' => 'nav_restaurants'],
  ['href' => 'activities.php',   'label' => '🎟️ Attractions & Tours',			'data_i18n' => 'nav_activities'],
];

// Hero content
$hero_title = "Discover DR Congo local Adventure";
$hero_subtitle = "Book hotels and enjoy unforgettable experiences around the DR CONGO";
$book_link = "hotel-list.php";

// Banner images (deduplicated)
$banner_images = [
  'Hotel' => ["pulmankin.jpg", "acordl'shi.jpg", "mbjmayi1.jpg", "kindu1.jpg"],
  'Mountains' => ['galopeuncheval.jpg', 'gomared.jpg', 'restin.jpg', 'Tanganyikisland.jpg', 'longplage.jpg'],
  'Beach' => ["Muandakcentral.jpg", "tangplage1.jpg", "plageklm.png", "lodge1.jpg", "vuedelaplage.jpg"],
  'Tourism' => ["pirogue.jpg", "moanda.jpg", "kisangani1.jpg", "tgnyikaplg.jpg", "tanzatanganyika.jpg", "leplagecalme.jpg"]
];

// Hotel listings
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
];
?>

<!DOCTYPE html>
<html lang="en">
	<head>
		<meta charset="UTF-8" />
		<!-- Meta Tags -->
		<meta charset="UTF-8" />
		<meta name="viewport" content="width=device-width, initial-scale=1.0" />
		<meta http-equiv="X-UA-Compatible" content="IE=edge" />
		<meta name="description" content="Book your trip to DRCongo with Yambi. Explore destinations, packages, and support in one place." />
		<meta name="keywords" content="DRCongo travel, Yambi booking, African tourism, trip planner" />
		<meta name="author" content="YambiDRCongo Team" />
		<meta name="viewport" content="width=device-width, initial-scale=1.0" />
		
		<!-- Title -->
		<title data-i18n="site_title">YambiDRCongo - Book Your Trip</title>

		<!-- Stylesheets -->
		<link rel="stylesheet" href="assets/css/styles.css" />
		<link rel="stylesheet" href="https://cdn.boxicons.com/fonts/basic/boxicons.min.css" /><!--used for the iconec import from boxicon website-->

		<!-- Favicon -->
		<link rel="icon" href="assets/images/favicon.ico" type="image/x-icon" /><!--used for the iconec import from boxicon website-->                                                                                                                                                   
		<!-- Scripts -->
		<script src="assets/js/indexscript.js" defer></script>  
		
	</head>
	
	<body>
		<header class="dashboard-header">
			<div class="header-top">
				<!-- 🔗 Logo -->
				<a href="#" class="logo">Yambi.com</a>

				<!-- 🔍 Search Bar -->
				<form action="search.html" method="GET" class="search-form">
				  <input type="text" name="query" placeholder="Search hotel, restaurants or place..." aria-label="Search" />
				  <button type="submit" class="search" aria-label="Search">Search</button>
				</form>

				<!-- 👤 User Auth -->
				<div class="user-auth">
				  <?php if (isset($_SESSION['login_error'])): ?>
					<div class="error-message"><?= htmlspecialchars($_SESSION['login_error']) ?></div>
					<?php unset($_SESSION['login_error']); ?>
				  <?php endif; ?>

				  <?php if ($userLoggedIn): ?>
					<div class="profile-box">
						<div class="avatar-circle" onclick="toggleDropdown()"><?= $firstLetter ?></div>
						<div class="dropdown" id="profileDropdown">
							<a href="account.php">My Account</a>
							<a href="backend/logout.php">Logout</a>
						</div>
					</div>
				  <?php else: ?>
					<button type="button" class="login-btn-modal">Login</button>
				  <?php endif; ?>
				</div>

				<!-- 🎟️ Support Ticket -->
				<div class="support-ticket">
					<button id="open-ticket-btn">
						Need Help?
						<span id="notification-badge" class="notification-badge" style="display:none;">0</span>
					</button>
				</div>

				<!-- 🌐 Language Switcher -->
				<div class="language-switcher">
					<label for="language-select">🌐 Language</label>
					<select id="language-select">
						<option value="en">English</option>
						<option value="fr">Français</option>
						<option value="ar">العربية</option>
						<option value="zh">中文</option>
					</select>
				</div>
			</div>

			<!-- 📁 Navigation -->
			<nav class="main-nav">
				<ul class="nav-menu">
				  <?php foreach ($nav_links as $link):
					$is_active = ($link['href'] === $current_page) ? 'active' : '';
				  ?>
					<li class="<?= $is_active ?>">
					  <a href="<?= htmlspecialchars($link['href']) ?>" data-i18n="<?= htmlspecialchars($link['data_i18n']) ?>">
						<?= htmlspecialchars($link['label']) ?>
					  </a>
					</li>
				  <?php endforeach; ?>
				</ul>
			</nav>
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
		</section>
		
		<!------------------------------------------SupportTicket creation--------------------------------------------------->
		<!-- Chatbot Panel -->
		<div id="chatbot-panel" class="chatbot-panel">
			<div class="chat-header">
				<h4>Support Chat</h4>
				<button id="close-chatbot">×</button>
			</div>
			<div id="chat-messages" class="chat-messages"></div>
			<div class="chat-input">
				<input type="text" id="chat-input" placeholder="Type your message..." />
				<button onclick="sendChatMessage()">Send</button>
			</div>
		</div>

		<!-- Support Form Panel -->
		<div id="ticket-form-panel" class="ticket-form-panel">
			<form action="create_ticket.php" method="POST" class="ticket-form">
				<h3>Create Support Ticket</h3>
				<input type="hidden" name="user_type" value="customer" />
				<label for="title">Title:</label>
				<input type="text" name="title" id="title" placeholder="Enter issue title" required />
				<label for="issue">Description:</label>
				<textarea name="issue" id="issue" rows="5" placeholder="Describe your issue..." required></textarea>
				<div class="form-actions">
					<button type="submit">Submit Ticket</button>
					<button type="button" id="close-ticket-panel">Cancel</button>
				</div>
			</form>
		</div>
		<!----------------------------------------somes popular hotels images section---------------------------------------->
		<section class="gallery-container">
			<section class="image-gallery">
				<h2>Popular Hotels & Tours</h2>
				<div class="gallery-grid">
					<?php foreach ($hotels as $hotel): ?>
						<div class="gallery-item">
							<img src="images/<?= htmlspecialchars($hotel['image']); ?>" alt="Hotel View" />
							<p><?= htmlspecialchars($hotel['description']); ?></p>
						</div>
					<?php endforeach; ?>
				</div>
			</section>
		</section>

		<!---------------------------------------------------- footer------------------------------------------------>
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
					<li><a href="#flight">Flights</a></li>
					<li><a href="#Ride">Ride</a></li>
					<li><a href="#boat">Boats</a></li>
					<li><a href="#Rent"> Rent Houses & Appartements</a></li>
					<li><a href="#Restaurants"> Restaurants & Bars</a></li>
					<li><a href="#activities">Atractions & Tours </a></li>				  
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
				<p> Website <a href="https//abtc.com">www.abtc.com</a></p> 
				<p> Email <a href="mailto:info@abtc.com">info@abtc.com</a></p>
				
				<p>&copy; 2025 abtc</p>
			</div>
		</footer>	
		<!--------------------------------------------------user signin and register popup option-------------------------------------------->		
		<!---------------🔐 Auth Modal : this call the registration forms and Logout to exit but he can still see the site pages------------->
		<!-- 🔐 Auth Modal -->
		<div id="auth-modal" class="modal-overlay" style="display: none;">
			<div class="modal-content">
				<span class="close-modal" onclick="closeAuthModal()">×</span>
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
								<input type="email" id="login_email" name="email" required>
							</div>
							<div class="form-group">
								<label for="login_password">Password</label>
								<input type="password" id="login_password" name="password" required>
							</div>
							  <button type="submit" name="login_btn" class="btn">Login</button>
							  <p>Don't have an account? <a href="#" onclick="toggleForms('register')">Register here</a></p>
						</form>
					</div>

				  <!-- 📝 Registration Form -->
					<form class="custom-register-form" id="register-form" action="backend/register_process.php" method="POST" style="display: none;">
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

						<button type="submit" name="register_btn" class="btn-register">Register</button>
						<p>Already have an account? <a href="#" onclick="toggleForms('login')">Login here</a></p>

						<p class="partner-invite">
						  Interested in becoming our <strong>partner</strong> and listing your services on Yambi.com? 
						  <a href="vendorlanding.php">Click here to Register</a>.
						</p>
					</form>
				</section>
			</div>
		</div>		
		
		<?php if (isset($_SESSION['registration_status'])): ?>
		  <script>
			document.addEventListener('DOMContentLoaded', () => {
			  alert("<?= $_SESSION['registration_status'] === 'success' ? 'Registration successful! Please log in.' : 'Account already exists. Please log in.' ?>");
			  document.querySelector('.login-btn-modal')?.click();
			});
		  </script>
		  <?php unset($_SESSION['registration_status']); ?>
		<?php endif; ?>
		
	</body>
</html>

