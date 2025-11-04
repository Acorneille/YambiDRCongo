<?php
session_start();
if (!isset($_SESSION['vendor_id'])) {
    header("Location: vendashboard.php");
    exit;
}

// Get initials from vendor name
function getInitials($name) {
    $parts = explode(' ', $name);
    $initials = '';
    foreach ($parts as $part) {
        $initials .= strtoupper(substr($part, 0, 1));
    }
    return $initials;
}
$vendorName = $_SESSION['vendor_name'] ?? 'Vendor';
$vendorInitials = getInitials($_SESSION['vendor_name']);
$subscriptionPlan = $_SESSION['vendor_subscription'] ?? 'No subscription info';

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Vendor Dashboard | YambiDRCongo</title>
  <link rel="stylesheet" href="assets/css/vendordashboard.css" />
  <script src="assets/js/vendordashboard.js" defer></script>
</head>
<body>

<header>
	<div class="header-top">
		<a href="#" class="logo">Yambi.com</a>		
		<header class="dashboard-header">
		  <h1>Welcome, <?= htmlspecialchars($vendorName); ?> to Yambi Vendor Dashboard</h1>

		<div class="profile-menu">
			<!-- Trigger with Avatar + Initials -->
			<div class="profile-trigger" onclick="toggleProfileDropdown()">
			  <div class="profile-badge">
				<img src="images/yambidrcongologo3.jpg" alt="User Avatar" class="avatar-inside">
				<span class="initials-inside"><?= $vendorInitials; ?></span>
			  </div>
			</div>

			<!-- Dropdown Menu -->
			<div id="profile-dropdown" class="profile-dropdown">
			  <span onclick="showPanel('myaccount')" class="clickable-label">My Account</span>
			  <span onclick="showPanel('setting')" class="clickable-label">Settings</span>
			  <a href="backend/logout.php">Log Out</a>
			</div>
		</div>
				
		<!-- 🎟️ Create Support Ticket -->			
		<div class="support-ticket">
			<button id="open-ticket-btn">
				Need Help?
				<span id="notification-badge" class="notification-badge" style="display:none;">0</span>
			</button>
		</div>
	</div>
			
</header>

	<main class="vendor-dashboard">
		<section class="dashboard-wrapper">    
			<!-- 📋 Sidebar -->				
			<aside class="dashboard-sidebar">
			  <!-- My Account -->
			  <h3>My Account</h3>
			  <ul class="activity-list">
				<li><label onclick="showPanel('myaccount')" class="clickable-label">My Account</label></li>
				<li><label onclick="showPanel('setting')" class="clickable-label">Setting</label></li>
				<li>
				  <label onclick="toggleSubmenu('bookings-submenu')" class="clickable-label">All My Bookings ▸</label>
				  <div id="bookings-submenu" class="submenu">
					<label onclick="showTab('bookings-pending')" class="clickable-label">Pending</label>
					<label onclick="showTab('bookings-success')" class="clickable-label">Successful</label>
					<label onclick="showTab('bookings-canceled')" class="clickable-label">Canceled</label>
				  </div>
				</li>
			  </ul>

			  <!-- Subscription Package -->
			  <h3>My Subscription Package</h3>
			  <ul class="activity-list">
				<?php
				session_start();
				$subscription = $_SESSION['vendor_subscription'] ?? 'Unknown';

				echo "<li><strong>Plan:</strong> " . htmlspecialchars($subscription) . "</li>";

				// Optional: show activities based on plan
				if ($subscription === 'basic') {
					echo "<li><button onclick=\"showPanel('hotel')\">Hotels</button></li>";
				} elseif ($subscription === 'premier') {
					echo "<li><button onclick=\"showPanel('hotel')\">Hotels</button></li>";
					echo "<li><button onclick=\"showPanel('flight')\">Flights</button></li>";
				} elseif ($subscription === 'enterprise') {
					echo "<li><button onclick=\"showPanel('hotel')\">Hotels</button></li>";
					echo "<li><button onclick=\"showPanel('flight')\">Flights</button></li>";
					echo "<li><button onclick=\"showPanel('train')\">Trains</button></li>";
					echo "<li><button onclick=\"showPanel('ride')\">Ride (Bus/Taxi)</button></li>";
				} elseif ($subscription === 'premium') {
					echo "<li><button onclick=\"showPanel('hotel')\">Hotels</button></li>";
					echo "<li><button onclick=\"showPanel('flight')\">Flights</button></li>";
					echo "<li><button onclick=\"showPanel('train')\">Trains</button></li>";
					echo "<li><button onclick=\"showPanel('ride')\">Ride (Bus/Taxi)</button></li>";
					echo "<li><button onclick=\"showPanel('boat')\">Boats</button></li>";
					echo "<li><button onclick=\"showPanel('rent')\">Houses & Appartements</button></li>";
					echo "<li><button onclick=\"showPanel('restaurant')\">Restaurants & Bars</button></li>";
					echo "<li><button onclick=\"showPanel('tour')\">Attractions & Tours</button></li>";
					echo "<li><button onclick=\"showPanel('request-activity')\">Request New Activity</button></li>";
				}
				?>
			  </ul>
			  <hr />
			</aside>

			<!-- 📋 Main Content Area -->
			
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
			
			<section class="dashboard-content">
				<h2 id="panel-title">Welcome to your service and activity Dashboard </h2>
				<!-- Dynamic Panels -->
				<div id="panel-hotel" class="dashboard-panel" style="display:none;">
					<!-- Hotel form goes here -->
				
					<h3>Fill out your Hotel and Rooms information </h3> 
					<form action="backend/add_hotel_room.php" method="POST" enctype="multipart/form-data"> 
						<!-- 🧱 Two-column form layout --> 
						<div class="form-grid-2col"> <!-- 🏨 Hotel Name --> 
							<div class="form-group"> <label>Hotel Name</label> 
								<input type="text" name="hotel_name" required> 
							</div> 
							<!-- 📍 Hotel Address --> 
							<div class="form-group"> 
								<label>Hotel Address</label> <input type="text" name="hotel_address" required> 
							</div> 
							<!-- 👥 Max Guests --> 
							<div class="form-group"> 
								<label>Max Guests</label> 
								<input type="number" name="max_guests" min="1" required> 
							</div> 
							<!-- 🗺️ Area Description (full width) --> 
							<div class="form-group full-width"> <label>Area Description</label> 
								<textarea name="area_description" placeholder="Describe the neighborhood, nearby landmarks, or accessibility..." rows="4"></textarea> 
							</div> 
							<!-- 📌 Location Pin --> 
							<div class="form-group"> 
								<label>Hotel Location Pin (Google Maps Link)</label> 
								<input type="url" name="location_pin" placeholder="Paste Google Maps link to hotel location" required> 
							</div> 
							<!-- 💵 Price --> 
							<div class="form-group"> <label>Price</label> 
								<input type="number" name="price" required> 
							</div> 
							<!-- 🖼 Room Image Upload (full width) --> 
							<div class="form-group"> <label>Upload Room Image</label> 
								<input type="file" name="room_image" accept="image/*" required> 
							</div> 
							<!-- 📅 Availability From --> 
							<div class="form-group"> <label>Available From</label> 
								<input type="date" name="available_from" required> 
							</div> 
							<!-- 📅 Availability To --> 
							<div class="form-group"> <label>Available To</label> 
								<input type="date" name="available_to" required> 
							</div> 
							<!-- 🍳 Breakfast Included --> 
							<div class="checkbox-group-wrapper"> 
								<label>Breakfast Options</label> 
								<div class="checkbox-group"> 
									<label><input type="checkbox" name="breakfast[]" value="included"> Included</label>
									<label><input type="checkbox" name="breakfast[]" value="not_included"> Not Included</label> 
								</div> 
							</div>						
							
						</div> 
						<!-- 🧱 Grouped Checkbox Sections in 3 Columns --> 
						<div class="checkbox-section-grid"> 
									 
							<!-- 🛗 Elevator Proximity --> 
							<div class="checkbox-group-wrapper"> 
								<label>Elevator Proximity</label> 
								<div class="checkbox-group"> 
									<label><input type="checkbox" name="elevator_proximity[]" value="near"> Near Elevator</label> 
									<label><input type="checkbox" name="elevator_proximity[]" value="far"> Far from Elevator</label> 
								</div> 
							</div> 
							<!-- 🏢 Floor Level --> 
							<div class="checkbox-group-wrapper"> 
								<label>Floor Level</label> 
								<div class="checkbox-group"> <label>
									<input type="checkbox" name="floor_level[]" value="low">Low Floor</label> 
									<label><input type="checkbox" name="floor_level[]" value="middle"> Middle Floor</label>
									<label><input type="checkbox" name="floor_level[]" value="high"> High Floor</label> 
								</div> 
							</div> 
							<!--Facilities-->
							<div class="checkbox-group-wrapper"> 
								<label>Facilities</label> 
								<div class="checkbox-group"> 
									<label><input type="checkbox" name="room_sevice[]" value="ocean">24/7 Room Service</label>
									<label><input type="checkbox" name="pickup[]" value="garden"> Airport Shuttle</label> 
									<label><input type="checkbox" name="pool[]" value="city"> Swimming Pool</label> 
								</div> 
							</div>
							<!-- 🌅 Room View --> 
							<div class="checkbox-group-wrapper"> 
								<label>Room Service & View</label> 
								<div class="checkbox-group"> 
									<label><input type="checkbox" name="room_sevice[]" value="ocean">24/7 Room Service</label>
									<label><input type="checkbox" name="room_view[]" value="ocean"> Ocean View</label> 
									<label><input type="checkbox" name="room_view[]" value="lake"> Lake View</label> 
									<label><input type="checkbox" name="room_view[]" value="garden"> Garden View</label> 
									<label><input type="checkbox" name="room_view[]" value="city"> City View</label> 
								</div> 
							</div> 
							<!-- 🛏 Bed Size --> 
							<div class="checkbox-group-wrapper"> 
								<label>Bed Size</label> 
								<div class="checkbox-group"> 
									<label><input type="checkbox" name="bed_size[]" value="king"> King Size Bed</label> 
									<label><input type="checkbox" name="bed_size[]" value="queen"> Queen Bed</label> <label>
									<input type="checkbox" name="bed_size[]" value="double"> Double Bed</label> 
									<label><input type="checkbox" name="bed_size[]" value="single"> Single Bed</label> 
								</div> 
							</div>		
							<!-- 🧰 Amenities --> 
							<div class="checkbox-group-wrapper"> 
								<label>Room Amenities</label> 
								<div class="checkbox-group"> 
									<label><input type="checkbox" name="amenities[]" value="air_condition"> Air Condition</label> 
									<label><input type="checkbox" name="amenities[]" value="wifi">Free Wi-Fi</label> 
									<label><input type="checkbox" name="amenities[]" value="television"> Television</label> 
									<label><input type="checkbox" name="amenities[]" value="bathub"> Bathub</label> 
									<label><input type="checkbox" name="amenities[]" value="private_toilet"> Private Toilet</label> 
								</div> 
							</div> 
						</div> 
							<button type="submit">Add Room</button>
								
					</form>		
				</div>

					<!-- Flight form goes here -->
					<div id="panel-flight" class="dashboard-panel" style="display:none;">
						<h3>Fill out your Flight Information</h3>
						<form action="backend/add_flight.php" method="POST" enctype="multipart/form-data">
						
						<!-- 🧱 Tree-column form layout -->
						<div class="form-grid-2col">
							<!-- 🏷️ Airline & Flight Number -->
							<div class="form-group">
								<label>Airline Name</label>
								<input type="text" name="airline_name" required>
							</div>
							<div class="form-group">
								<label>Flight Number</label>
								<input type="text" name="flight_number" required>
							</div>

							<!-- 🌍 Route Info -->
							<div class="form-group">
								<label>Departure Airport (IATA Code)</label>
								<input type="text" name="departure_airport" required>
							</div>
							<div class="form-group">
								<label>Arrival Airport (IATA Code)</label>
								<input type="text" name="arrival_airport" required>
							</div>

							<!-- 🕒 Schedule -->
							<div class="form-group">
								<label>Departure Date & Time</label>
								<input type="datetime-local" name="departure_time" required>
							</div>
							<div class="form-group">
								<label>Arrival Date & Time</label>
								<input type="datetime-local" name="arrival_time" required>
							</div>
							<div class="form-group">
								<label>Flight Duration (HH:MM)</label>
								<input type="text" name="flight_duration" required>
							</div>
							<div class="form-group">
								<label>Frequency</label>
								<select name="frequency" required>
								  <option value="daily">Daily</option>
								  <option value="weekly">Weekly</option>
								  <option value="specific">Specific Days</option>
								</select>
							</div>

							<!-- 💺 Seat Classes -->
							<div class="form-group">
								<label>Available Classes</label>
								<select name="seat_classes[]" multiple required>
								  <option value="economy">Economy</option>
								  <option value="business">Business</option>
								  <option value="first">First Class</option>
								</select>
							</div>
							<div class="form-group">
								<label>Seats per Class</label>
								<input type="text" name="seats_per_class" placeholder="e.g. Economy:150, Business:30" required>
							</div>

							<!-- 💵 Pricing -->
							<div class="form-group">
								<label>Base Fare (USD)</label>
								<input type="number" name="base_fare" required>
							</div>
							<div class="form-group">
								<label>Taxes & Fees (USD)</label>
								<input type="number" name="taxes_fees" required>
							</div>

							<!-- 📦 Baggage & Policies -->
							<div class="form-group">
								<label>Baggage Allowance</label>
								<input type="text" name="baggage_allowance" placeholder="e.g. 1 checked bag, 7kg carry-on">
							</div>
							<div class="form-group">
								<label>Refund Policy</label>
								<textarea name="refund_policy" rows="3"></textarea>
							</div>
							<div class="form-group">
								<label>Cancellation Charges</label>
								<textarea name="cancellation_charges" rows="3"></textarea>
							</div>

							<!-- 📎 Documents -->
							<div class="form-group">
								<label>Upload Airline License or Agreement</label>
								<input type="file" name="airline_document" accept=".pdf,.jpg,.jpeg,.png">
							</div>
							<div class="form-group">
								<label>IATA Accreditation Number</label>
								<input type="text" name="iata_number">
							</div>
						</div>

						<!-- 🧰 Add-ons & Services -->
						<div class="checkbox-section-grid">
							<div class="checkbox-group-wrapper">
								<label>Meal Options</label>
								<div class="checkbox-group">
								  <label><input type="checkbox" name="meal_options[]" value="vegetarian"> Vegetarian</label>
								  <label><input type="checkbox" name="meal_options[]" value="halal"> Halal</label>
								  <label><input type="checkbox" name="meal_options[]" value="kosher"> Kosher</label>
								  <label><input type="checkbox" name="meal_options[]" value="standard"> Standard</label>
								</div>
							</div>

							<div class="checkbox-group-wrapper">
								<label>In-flight Services</label>
								<div class="checkbox-group">
								  <label><input type="checkbox" name="services[]" value="wifi"> Wi-Fi</label>
								  <label><input type="checkbox" name="services[]" value="entertainment"> Entertainment</label>
								  <label><input type="checkbox" name="services[]" value="special_assistance"> Special Assistance</label>
								</div>
							</div>
						</div>

						<button type="submit">Add Flight</button>
					</form>
				</div>			
					
				<!-------------------------- Trains form goes here--------------------------------------->
				
				<div id="panel-train" class="dashboard-panel" style="display:none;">
					<h3>Fill out your Train Service Information</h3>
					<form action="backend/add_train.php" method="POST" enctype="multipart/form-data">
						<!-- 🧱 three-column form layout -->
						<div class="form-grid-2col">
							<!-- 🚆 Train Operator & Number -->
							<div class="form-group">
								<label>Train Operator</label>
								<input type="text" name="train_operator" required>
							</div>
							<div class="form-group">
								<label>Train Number</label>
								<input type="text" name="train_number" required>
							</div>

							<!-- 🌍 Route Info -->
							<div class="form-group">
								<label>Departure Station</label>
								<input type="text" name="departure_station" required>
							</div>
							<div class="form-group">
								<label>Arrival Station</label>
								<input type="text" name="arrival_station" required>
							</div>

							<!-- 🕒 Schedule -->
							<div class="form-group">
								<label>Departure Date & Time</label>
								<input type="datetime-local" name="departure_time" required>
							</div>
							<div class="form-group">
								<label>Arrival Date & Time</label>
								<input type="datetime-local" name="arrival_time" required>
							</div>
							<div class="form-group">
								<label>Journey Duration (HH:MM)</label>
								<input type="text" name="journey_duration" required>
							</div>
							<div class="form-group">
								<label>Frequency</label>
								<select name="frequency" required>
								  <option value="daily">Daily</option>
								  <option value="weekly">Weekly</option>
								  <option value="specific">Specific Days</option>
								</select>
							</div>
							<!-- 💺 Seat Classes -->
							<div class="form-group">
								<label>Available Classes</label>
								<select name="seat_classes[]" multiple required>
								  <option value="standard">Standard</option>
								  <option value="first">First Class</option>
								  <option value="sleeper">Sleeper</option>
								</select>
							</div>
							<div class="form-group">
								<label>Seats per Class</label>
								<input type="text" name="seats_per_class" placeholder="e.g. Standard:200, Sleeper:50" required>
							</div>

							<!-- 💵 Pricing -->
							<div class="form-group">
								<label>Base Fare (USD)</label>
								<input type="number" name="base_fare" required>
							</div>
							<div class="form-group">
								<label>Taxes & Fees (USD)</label>
								<input type="number" name="taxes_fees" required>
							</div>

						  <!-- 📦 Baggage & Policies -->
						  <div class="form-group">
							<label>Baggage Allowance</label>
							<input type="text" name="baggage_allowance" placeholder="e.g. 1 checked bag, 5kg carry-on">
						  </div>
						  <div class="form-group">
							<label>Refund Policy</label>
							<textarea name="refund_policy" rows="3"></textarea>
						  </div>
						  <div class="form-group">
							<label>Cancellation Charges</label>
							<textarea name="cancellation_charges" rows="3"></textarea>
						  </div>

						  <!-- 📎 Documents -->
						  <div class="form-group">
							<label>Upload Operator License or Agreement</label>
							<input type="file" name="operator_document" accept=".pdf,.jpg,.jpeg,.png">
						  </div>
						  <div class="form-group">
							<label>Railway Accreditation Number</label>
							<input type="text" name="railway_accreditation">
						  </div>
						</div>

						<!-- 🧰 Add-ons & Services -->
						<div class="checkbox-section-grid">
						  <div class="checkbox-group-wrapper">
							<label>Onboard Services</label>
							<div class="checkbox-group">
							  <label><input type="checkbox" name="services[]" value="wifi"> Wi-Fi</label>
							  <label><input type="checkbox" name="services[]" value="entertainment"> Entertainment</label>
							  <label><input type="checkbox" name="services[]" value="meals"> Meals</label>
							  <label><input type="checkbox" name="services[]" value="special_assistance"> Special Assistance</label>
							</div>
						  </div>

						  <div class="checkbox-group-wrapper">
							<label>Seat Features</label>
							<div class="checkbox-group">
							  <label><input type="checkbox" name="seat_features[]" value="recliner"> Recliner Seats</label>
							  <label><input type="checkbox" name="seat_features[]" value="charging"> Charging Ports</label>
							  <label><input type="checkbox" name="seat_features[]" value="window"> Window View</label>
							</div>
						  </div>
						</div>

						<button type="submit">Add Train Service</button>
					</form>
				</div>
							
				<!-------------------------- rides form goes here------------------------->
				
				<div id="panel-ride" class="dashboard-panel" style="display:none;">
					<h3>Fill out your Ride Service Information</h3>
					<div class="ride-form-grid">
						<!-- 🚕 Taxi Section -->
						<form class="ride-form taxi-form" action="backend/add_taxi.php" method="POST" enctype="multipart/form-data">
							<h4>Taxi Service (1+3 Seats)</h4>

							<div class="form-group">
								<label>Taxi Operator Name</label>
								<input type="text" name="taxi_operator" required>
							</div>

							<div class="form-group">
								<label>Vehicle Model</label>
								<input type="text" name="taxi_model" required>
							</div>

							<div class="form-group">
								<label>License Plate</label>
								<input type="text" name="taxi_plate" required>
							</div>

							<div class="form-group">
								<label>Available From</label>
								<input type="date" name="taxi_available_from" required>
							</div>

							<div class="form-group">
								<label>Available To</label>
								<input type="date" name="taxi_available_to" required>
							</div>

							<div class="form-group">
								<label>Base Fare (USD)</label>
								<input type="number" name="taxi_base_fare" required>
							</div>

							<div class="form-group">
								<label>Per Kilometer Rate (USD)</label>
								<input type="number" name="taxi_km_rate" required>
							</div>

							<div class="form-group">
								<label>Upload Vehicle Image</label>
								<input type="file" name="taxi_image" accept="image/*">
							</div>

							<button type="submit">Add Taxi Service</button>
						</form>

						<!-- 🚌 Bus Section -->
						<form class="ride-form bus-form" action="backend/add_bus.php" method="POST" enctype="multipart/form-data">
							<h4>Bus Service (64 Seats)</h4>

							<div class="form-group">
								<label>Bus Operator Name</label>
								<input type="text" name="bus_operator" required>
							</div>

							<div class="form-group">
								<label>Bus Model</label>
								<input type="text" name="bus_model" required>
							</div>

							<div class="form-group">
								<label>License Plate</label>
								<input type="text" name="bus_plate" required>
							</div>

							<div class="form-group">
								<label>Number of Seats</label>
								<input type="number" name="bus_seat_count" value="64" required>
							</div>

							<div class="form-group">
								<label>Available From</label>
								<input type="date" name="bus_available_from" required>
							</div>

							<div class="form-group">
								<label>Available To</label>
								<input type="date" name="bus_available_to" required>
							</div>

							<div class="form-group">
								<label>Base Fare (USD)</label>
								<input type="number" name="bus_base_fare" required>
							</div>

							<div class="form-group">
								<label>Per Kilometer Rate (USD)</label>
								<input type="number" name="bus_km_rate" required>
							</div>

							<div class="form-group">
								<label>Upload Vehicle Image</label>
								<input type="file" name="bus_image" accept="image/*">
							</div>

							<button type="submit">Add Bus Service</button>
						</form>
					</div>
				</div>
						  

			  <!-- Add other business panels here -->

			  <!-- 🆕 Request New Activity -->
				<div id="panel-request-activity" class="dashboard-panel" style="display:none;">
					<h3>Request a New Activity</h3>
					<form id="new-activity-form" onsubmit="submitNewActivity(event)">
						<label for="activity-type">Select Activity Type:</label>
						<select id="activity-type" required>
							<option value="">-- Choose --</option>
							<option value="hotel">Hotels</option>
							<option value="flight">Flights</option>
							<option value="guide">Guides</option>
							<option value="train">Trains</option>
							<option value="ride">Ride (Bus/Taxi)</option>
							<option value="boat">Boats</option>
							<option value="rent">Houses & Appartements</option>
							<option value="restaurant">Restaurants & Bars</option>
							<option value="tour">Attractions & Tours</option>
						</select>

						<label for="activity-description">Description:</label>
						<textarea id="activity-description" rows="4" required></textarea>

						<button type="submit">Submit Request</button>
					</form>
				</div>	
				
			</section>
		</section>
	</main>

<footer>
  <div class="footer-container">
    <p>Contact: <a href="mailto:info@yambidrcongo.com">info@yambidrcongo.com</a></p>
    <p>&copy; 2025 YambiDRCongo | Powered by ABTC</p>
  </div>
</footer>

</body>
</html>
