<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$userLoggedIn = isset($_SESSION['vendor_id']);
$userName = $_SESSION['user_name'] ?? '';
$firstLetter = $userLoggedIn ? strtoupper(substr($userName, 0, 1)) : '';


// Optional: Retrieve session data if available
$name = $_SESSION['name'] ?? null;
$alerts = $_SESSION['alerts'] ?? [];
$active_form = $_SESSION['active_form'] ?? ''; // 'login' or 'register'
$current_page = basename($_SERVER['PHP_SELF']); // e.g., 'index.php'

// Dynamic Nav links

$nav_links = [
  ['href' => 'index.php',        'label' => '🏠 Home',               'data_i18n' => 'nav_home'],
  ['href' => 'hotels.php',       'label' => '🏨 Hotels',             'data_i18n' => 'nav_hotels'],
  ['href' => 'flights.php',      'label' => '✈️ Flights',            'data_i18n' => 'nav_flight'],
  ['href' => 'trains.php',       'label' => '🚆 Trains',             'data_i18n' => 'nav_train'],
  ['href' => 'ride.php',         'label' => '🚖 Ride',               'data_i18n' => 'nav_ride'],
  ['href' => 'boats.php',        'label' => '🛥️ Boats',              'data_i18n' => 'nav_boat'],
  ['href' => 'rent.php',         'label' => '🏘️ Rent Houses & Appartements','data_i18n' => 'nav_rent'],
  ['href' => 'restaurants.php',  'label' => '🍽️ Restaurants & Bars', 'data_i18n' => 'nav_restaurants'],
  ['href' => 'activities.php',   'label' => '🎟️ Attractions & Tours','data_i18n' => 'nav_activities'],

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

// Hotel preference

$hotels = [
  [
    'image' => 'pulmankin.jpg',
    'room_image' => 'pulmankin-room.jpg', // for room detailed images
    'description' => 'Luxury Hotel in Kinshasa',
    'city' => 'Kinshasa',
    'view' => 'city',
    'bed_type' => 'king',
    'floor' => 'high',
    'elevator' => 'near',
    'amenities' => ['wifi', 'air-conditioning', 'private-toilet']
  ],
  [
    'image' => "acordl'shi.jpg",
    'room_image' => 'acordlshi-room.jpg', // for room detailed images
    'description' => 'Luxury Hotel in Lubumbashi',
    'city' => 'Lubumbashi',
    'view' => 'garden',
    'bed_type' => 'queen',
    'floor' => 'middle',
    'elevator' => 'far',
    'amenities' => ['wifi', 'bathtub','air-conditioning', 'private-toilet']
  ],
  [
    'image' => 'pulmankin.jpg',
	'room_image' => 'acordlshi-room.jpg', // for room detailed images
    'description' => 'Luxury Hotel in Kinshasa',
    'city' => 'Kinshasa',
    'view' => 'city',
    'bed_type' => 'king',
    'floor' => 'high',
    'elevator' => 'near',
    'amenities' => ['wifi', 'air-conditioning', 'private-toilet']
  ],
  [
    'image' => 'acordl\'shi.jpg',
	'room_image' => 'acordlshi-room.jpg', // for room detailed images
    'description' => 'Luxury Hotel in Lubumbashi',
    'city' => 'Lubumbashi',
    'view' => 'garden',
    'bed_type' => 'queen',
    'floor' => 'middle',
    'elevator' => 'far',
    'amenities' => ['wifi', 'bathtub']
  ],
  [
    'image' => 'mbjmayi1.jpg',
	'room_image' => 'pulmankin-room.jpg', // for room detailed images
    'description' => 'Luxury Hotel in Mbuji-Mayi',
    'city' => 'Mbuji-Mayi',
    'view' => 'lake',
    'bed_type' => 'double',
    'floor' => 'low',
    'elevator' => 'near',
    'amenities' => ['wifi', 'air-conditioning']
  ],
  //add hotel by city
  [
    'image' => 'pulmankin.jpg',
	'room_image' => 'pulmankin-room.jpg', // for room detailed images
    'description' => 'Luxury Hotel in Kinshasa',
    'city' => 'Kinshasa',
    'view' => 'city',
    'bed_type' => 'king',
    'floor' => 'high',
    'elevator' => 'near',
    'amenities' => ['wifi', 'air-conditioning', 'private-toilet']
  ],
  //add hotel by city
  [
    'image' => 'pulmankin.jpg',
	'room_image' => 'pulmankin-room.jpg', // for room detailed images
    'description' => 'Luxury Hotel in Kinshasa',
    'city' => 'Kinshasa',
    'view' => 'city',
    'bed_type' => 'king',
    'floor' => 'high',
    'elevator' => 'near',
    'amenities' => ['wifi', 'air-conditioning', 'private-toilet']
  ],
  //add hotel by city
  [
    'image' => 'pulmankin.jpg',
	'room_image' => 'pulmankin-room.jpg', // for room detailed images
    'description' => 'Luxury Hotel in Kinshasa',
    'city' => 'Kinshasa',
    'view' => 'city',
    'bed_type' => 'king',
    'floor' => 'high',
    'elevator' => 'near',
    'amenities' => ['wifi', 'air-conditioning', 'private-toilet']
  ],
  [
    'image' => 'pulmankin.jpg',
	'room_image' => 'pulmankin-room.jpg', // for room detailed images
    'description' => 'Luxury Hotel in Kinshasa',
    'city' => 'Kinshasa',
    'view' => 'city',
    'bed_type' => 'king',
    'floor' => 'high',
    'elevator' => 'near',
    'amenities' => ['wifi', 'air-conditioning', 'private-toilet']
  ],
  [
    'image' => 'pulmankin.jpg',
	'room_image' => 'pulmankin-room.jpg', // for room detailed images
    'description' => 'Luxury Hotel in Kinshasa',
    'city' => 'Kinshasa',
    'view' => 'city',
    'bed_type' => 'king',
    'floor' => 'high',
    'elevator' => 'near',
    'amenities' => ['wifi', 'air-conditioning', 'private-toilet']
  ],
  // Add more hotels with full preference data...

];

// -------------------------- Destination Cities ----------------------
$cities = [
  "Kinshasa", "Lubumbashi", "Mbuji-Mayi", "Kananga", "Kisangani", "Goma", "Bukavu", "Kindu", "Kalemie", "Kolwezi",
  "Kamina", "Mbandaka", "Bunia", "Beni", "Boende", "Buta", "Butembo", "Bandundu ville", "Gemena", "Isiro", "Uvira",
  "Matadi", "Masisi", "Boma", "Tshikapa", "Gbadolite", "Lisala", "Kenge", "Lusambo", "Kabinda"
];

// ---------------------- Room Preferences ----------------------
$views = ["lake" => "Lake View", "garden" => "Garden View", "city" => "City View"];
$bed_types = ["king" => "King Size Bed", "queen" => "Queen Bed", "double" => "Double Bed", "single" => "Single Bed"];
$floors = ["low" => "Low Floor", "middle" => "Middle Floor", "high" => "High Floor"];
$elevator_options = ["near" => "Near Elevator", "far" => "Far from Elevator"];
$amenities = ["air-conditioning" => "Air Conditioning", "wifi" => "Wi-Fi", "bathtub" => "Bathtub", "private-toilet" => "Private Toilet"];

// -------------------------------Handle Search Inputs ----------------------
$search_city = $_GET['city'] ?? '';
$search_view = $_GET['view'] ?? '';
$search_bed = $_GET['bed_type'] ?? '';
$search_floor = $_GET['floor'] ?? '';
$search_elevator = $_GET['elevator'] ?? '';
$search_visitors = $_GET['visitors'] ?? '';
$search_amenities = $_GET['amenities'] ?? []; // array from checkboxes

// --------------------------------Filter Hotels ----------------------
$filtered_hotels = array_filter($hotels, function($hotel) use (
  $search_city, $search_view, $search_bed, $search_floor,$search_visitors, $search_elevator, $search_amenities
) {
  if ($search_city && stripos($hotel['city'], $search_city) === false) return false;
  if ($search_view && $hotel['view'] !== $search_view) return false;
  if ($search_bed && $hotel['bed_type'] !== $search_bed) return false;
  if ($search_floor && $hotel['floor'] !== $search_floor) return false;
  if ($search_elevator && $hotel['elevator'] !== $search_elevator) return false;
  foreach ($search_amenities as $amenity) {
    if (!in_array($amenity, $hotel['amenities'])) return false;
  }
  return true;
});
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
			</div>

			<!-- 📁 Navigation -->
			<nav class="main-nav">
				<ul class="nav-menu">
				  <?php
				  $current_page = basename($_SERVER['PHP_SELF']);
				  foreach ($nav_links as $link):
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
		    </div></br>
		</section ></br>
		<!---------------------------------Search and Book Hotel by city and filer the preferences --------------------------------->
		<section class="search-container">
			<form id="hotel-search-form" method="GET" class="hotel-search-form">
				<div class="top-row">
					<div class="form-group">
						<label for="city">Choose your destination city:</label>
						<select id="city" name="city">
							<option value="">Choose a city</option>
							  <?php foreach ($cities as $city): ?>
								<option value="<?= htmlspecialchars($city); ?>"><?= htmlspecialchars($city); ?></option>
							  <?php endforeach; ?>
						</select>
					</div>
					<div class="form-group">
						<label for="visitors">👥 Number of Visitors:</label>
						<input type="number" id="visitors" name="visitors" min="1" max="10" placeholder="e.g. 2" />
					</div>
					<div class="form-group">
						<label for="checkin">Check-in:</label>
						<input type="date" id="checkin" name="checkin" />
					</div>
					<div class="form-group">
						<label for="checkout">Check-out:</label>
						<input type="date" id="checkout" name="checkout" />
					</div>
				</div>
				<p id="night-count" class="highlighted-nights"></p>

				<div class="form-grid">
					<div id="view-favorites" class="view-favorites-link">
					❤️ <span>View Favorites</span>
					</div> <!----favorites button-->
					
					<div class="form-group">
						<label for="elevator">Elevator Proximity</label>
						<select id="elevator" name="elevator">
							<option value="">Select Option</option>
							<option value="near">Near Elevator</option>
							<option value="far">Far from Elevator</option>
						</select>
					</div>
					<div class="form-group">
						<label for="floor">Floor Level:</label>
						<select id="floor" name="floor">
							<option value="">Select Floor</option>
							<option value="low">Low Floor</option>
							<option value="middle">Middle Floor</option>
							<option value="high">High Floor</option>
						</select>
					</div>

					<div class="form-group">
						<label for="view">View Type</label>
						<select id="view" name="view">
						  <option value="">Select View</option>
						  <option value="ocean">Ocean View</option>
						  <option value="lake">Lake View</option>
						  <option value="garden">Garden View</option>
						  <option value="city">City View</option>
						</select>
					</div>
					
					<div class="form-group">
						<label for="bed_type">🛏️ Bed Size:</label>					
						<select id="bed_type" name="bed_type">
						  <option value="">Select Bed Size</option>
						  <?php foreach ($bed_types as $key => $label): ?>
							<option value="<?= $key ?>"><?= $label ?></option>
						  <?php endforeach; ?>
						</select>
					</div>						
				</div>	
				<fieldset class="amenities-column">
						<legend>🧰 Amenities:</legend>
						<label><input type="checkbox" name="amenities[]" value="air-conditioning" />❄️ Air Conditioning</label>
						<label><input type="checkbox" name="amenities[]" value="wifi" />📶 Wi-Fi</label>
						<label><input type="checkbox" name="amenities[]" value="television" />📺 Television</label>
						<label><input type="checkbox" name="amenities[]" value="bathtub" />🛁 Bathtub</label>
						<label><input type="checkbox" name="amenities[]" value="private-toilet" />🚽 Private Toilet</label>
						
				</fieldset>
				<div class="button-row">
				  <button type="submit">Search Hotels</button>
				</div>			
			</form>
		</section>		
	<!---------------------------------End of search and Book Hotel by city and filer the preferences ----------------------------->	
	
	<!--------------------------------------- Hotels search result and image-gallery ---------------------------------------------->
	<section class="gallery-container">
		
		<section class="search-results <?= $search_initiated ? 'visible' : 'hidden'; ?>">
			<h2>Search Results</h2>
			<div id="loading-spinner" class="spinner hidden"> <!--loading spiner-->
				<div class="spinner-icon"></div>
				<p>Searching hotels...</p>
			</div>

			<div id="hotel-list" class="hotel-grid">
				<?php if (empty($filtered_hotels)): ?>
				<p>No hotels match your criteria.</p>
				<?php else: ?>
					<?php foreach ($filtered_hotels as $hotel): ?>
						<div class="hotel-tile" data-id="<?= htmlspecialchars($hotel['id']); ?>">
							<div class="hotel-header">
								<img src="images/<?= htmlspecialchars($hotel['image']); ?>" alt="<?= htmlspecialchars($hotel['name']); ?>" />
								<h3><?= htmlspecialchars($hotel['name']); ?></h3>
								<p class="hotel-city">📍 <?= htmlspecialchars($hotel['city']); ?></p>
							</div>

							<div class="room-details">
								<h4>Room Package</h4>
								
								<img src="images/<?= htmlspecialchars($hotel['room_image'] ?? 'default-room.jpg'); ?>" alt="Room View" class="room-image" />
									<ul class="room-properties">
										<li><strong>View:</strong> <?= ucfirst($hotel['view']); ?></li>
										<li><strong>Bed Type:</strong> <?= ucfirst($hotel['bed_type']); ?></li>
										<li><strong>Floor:</strong> <?= ucfirst($hotel['floor']); ?></li>
										<li><strong>Elevator:</strong> <?= ucfirst($hotel['elevator']); ?></li>
										<li><strong>Amenities:</strong> <?= implode(', ', array_map('ucfirst', $hotel['amenities'])); ?></li>
									</ul>
							</div>

							<div class="hotel-actions">
							  <button class="book-btn">Book Now</button>
							</div>
						</div>
					<?php endforeach; ?>
				<?php endif; ?>
			</div>
		</section>
	</section>
	<!----------------------popular hotel in the selected city--------------------------------->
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
	
	<!-----------------------------footer--------------------- -->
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
		<script src="assets/js/hotels.js"></script>
		<script src="assets/js/translate.js"></script>

	</body>
</html>