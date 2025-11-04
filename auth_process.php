<?php
session_start();
require_once 'config.php'; // Assumes $conn is your mysqli connection
$name = $_SESSION['name'] ?? null;
$alerts = $_SESSION['alerts'] ?? [];
$active_form = $_SESSION['active_form'] ?? 'login';
unset($_SESSION['alerts'], $_SESSION['active_form']);

function setAlert($type, $message, $form = null) {
    $_SESSION['alerts'][] = [
        'type' => $type,
        'message' => $message
    ];
    if ($form) {
        $_SESSION['active_form'] = $form;
    }
}

// Handle Registration
if (isset($_POST['register_btn'])) {
    $name     = trim($_POST['name']);
    $email    = trim($_POST['email']);
    $password = $_POST['password'];

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        setAlert('error', 'Invalid email format.', 'register');
        header('Location: indextst.php');
        exit();
    }

    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        setAlert('error', 'Email is already registered!', 'register');
    } else {
        $password_hash = password_hash($password, PASSWORD_DEFAULT);
        $insert = $conn->prepare("INSERT INTO users (name, email, password_hash) VALUES (?, ?, ?)");
        $insert->bind_param("sss", $name, $email, $password_hash);
        if ($insert->execute()) {
            setAlert('success', 'Registration successful. Please log in.', 'login');
        } else {
            setAlert('error', 'Registration failed. Please try again.', 'register');
        }
        $insert->close();
    }

    $stmt->close();
    header('Location: indextst.php');
    exit();
}

// Handle Login
if (isset($_POST['login_btn'])) {
    $email    = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT id, name, password_hash FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $user   = $result->fetch_assoc();

    if ($user && password_verify($password, $user['password_hash'])) {
        $_SESSION['name'] = $user['name'];
        setAlert('success', 'Login successful');
    } else {
        setAlert('error', 'Incorrect email or password!', 'login');
    }

    $stmt->close();
    header('Location: indextst.php');
    exit();
}
?>

<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title data-i18n="site_title">YambiDRCongo - Book Your Trip</title>
  <link rel="stylesheet" href="assets/css/styles.css" />
  <link rel="stylesheet" href="assets/js/script.js" />
  <link href='https://cdn.boxicons.com/fonts/basic/boxicons.min.css' rel='stylesheet'> <!--used for the iconec import from boxicon website-->
  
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
            <div class="avatar-circle"><?= is_string($name) && strlen($name) > 0 ? strtoupper(htmlspecialchars($name[0])): ''; ?></div>
            <div class="dropdown">
              <a href="#">My Account</a>
              <a href="#">Logout</a>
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
      <a href="index.html" data-i18n="nav_home">Home</a>
      <a href="hotels.html" data-i18n="nav_hotels">Hotels</a>
      <a href="transports.html" data-i18n="nav_transports">Transports</a>
      <a href="flight.html" data-i18n="nav_flight">Flight</a>
      <a href="train.html" data-i18n="nav_train">Train</a>
      <a href="ride.html" data-i18n="nav_ride">Ride</a>
      <a href="boat.html" data-i18n="nav_boat">Boat</a>
      <a href="restaurants.html" data-i18n="nav_restaurants">Restaurants & Bars</a>
      <a href="activities.html" data-i18n="nav_activities">Attractions & Tours</a>
      <a href="contact.html" data-i18n="nav_contact">Contact</a>
    </nav>
  </div>
</header>

<section>
  <h1>Hey <?= htmlspecialchars($name ?? 'Traveler'); ?>!</h1>
</section>

	<?php if (!empty($alerts)): ?>
		<div class="alert-box">
		<?php foreach ($alerts as $alert): ?>
			<div class="alert <?= htmlspecialchars($alert['type']); ?>">
				<span><?= htmlspecialchars($alert['message']); ?></span>
			</div>
		<?php endforeach; ?>
		</div>
	<?php endif; ?>

	<div class="auth-modal <?= $active_form === 'register' ? 'show slide' : ($active_form === 'login' ? 'show' : ''); ?>">
		<button type="button" class="close-btn-modal">
			<i class="bx bx-x"></i>
		</button>

		<!-- Login Form -->
		<div class="form-box login">
			<h2>Login</h2>
			<form action="auth_process.php" method="POST">
				<div class="input-box">
					<input type="email" name="email" placeholder="Email" required />
					<i class="bx bxs-envelope"></i>
				</div></br></br>
				<div class="input-box">
					<input type="password" name="password" placeholder="Password" required />
					<i class="bx bxs-lock"></i>
				</div></br></br>

				<button type="submit" name="login_btn" class="btn">Login</button>
					<p>Don't have an account yet? <a href="#" class="register-link">Register</a></p>
			</form>
		</div>

	  <!-- Register Form -->
		<div class="form-box register">
			<h2>Register</h2>
			<form action="auth_process.php" method="POST">
				<div class="input-box">
					<input type="text" name="name" placeholder="Name" required />
					<i class="bx bxs-user"></i>
				</div>

				<div class="input-box">
					<input type="email" name="email" placeholder="Email" required />
					<i class="bx bxs-envelope"></i>
				</div>

				<div class="input-box">
					<input type="password" name="password" placeholder="Password" required />
					<i class="bx bxs-lock"></i>
				</div>

				<button type="submit" name="register_btn" class="btn">Register</button>
					<p>Already have an account? <a href="#" class="login-link">Login</a></p>
			</form>
	    </div>
	</div>


<footer>
  <div class="footer-container">
    <div class="footer-column">
      <h4>Contact Us</h4>
      <p>Email: <a href="mailto:info@yambidrcongo.com">info@yambidrcongo.com</a></p>
      <p>Phone: +243-81-123-4567</p>
    </div>
    <div class="footer-column">
      <h4>Quick Links</h4>
      <ul>
        <li><a href="#hotels">Hotels</a></li>
        <li><a href="#flight">Flight</a></li>
        <li><a href="#bus">Bus</a></li>
        <li><a href="#boat">Boat</a></li>
        <li><a href="#restaurants">Restaurants & Bars</a></li>
        <li><a href="#activities">Attractions & Tours</a></li>
        <li><a href="#contact">Contact</a></li>
      </ul>
    </div>
    <div class="footer-column">
      <h4>Our Partners</h4>
      <ul>
        <li>Booking.com</li>
        <li>Trip.com</li>
        <li>RDC Coeur D'Afrique</li>
        <li>Ministère du Tourisme RDC</li>
      </ul>
    </div>
  </div>
  <div class="footer-bottom">
    <p>All rights reserved.</p>
    <p>Actual Business and Technology Company</p>
    <a href="https://abtc.com">www.abtc.com</a>
    <p>Email: <a href="mailto:info@abtc.com">info@abtc.com</a></p>
    <p>&copy; 2025 ABTC</p>
  </div>
</footer>

<script src="assets/js/script.js"></script>
</body>
</html>

