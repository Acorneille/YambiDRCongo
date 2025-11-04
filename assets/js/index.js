<!DOCTYPE html>
<html lang="en">
<script>
  const translations = {
    en: {
      hero_title: "Discover Your Next Adventure",
      hero_subtitle: "Book hotels and unforgettable experiences around the world."
    },
    fr: {
      hero_title: "Découvrez votre prochaine aventure",
      hero_subtitle: "Réservez des hôtels et des expériences inoubliables dans le monde entier."
    },
    ar: {
      hero_title: "اكتشف مغامرتك القادمة",
      hero_subtitle: "احجز الفنادق والتجارب التي لا تُنسى حول العالم."
    },
    zh: {
      hero_title: "探索您的下一次冒险",
      hero_subtitle: "预订酒店和难忘的全球体验。"
    }
  };

  const languageSelect = document.getElementById('language-select');

  languageSelect.addEventListener('change', () => {
    const lang = languageSelect.value;
    document.querySelectorAll('[data-i18n]').forEach(el => {
      const key = el.getAttribute('data-i18n');
      el.textContent = translations[lang][key];
    });
  });
</script>
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>YambiDRCongo - Book Your Trip</title>
  <link rel="stylesheet" href="styles.css" />
</head>
<body>
  <header>
  <!--language switcher-->

<div class="language-switcher">
  <label for="language-select">🌐 Language:</label>
  <select id="language-select">
    <option value="en">English</option>
    <option value="fr">Français</option>
    <option value="ar">العربية</option>
    <option value="zh">中文</option>
  </select>
</div>
    <h1>YAMBIDRCONGO </h1>
    <nav>
	  <a href="index.html">Home</a>
      <a href="hotels.html">Hotels</a>
	  <a href="flight">Flight</a>
	  <a href="train">Train</a>
	  <a href="bus">Bus</a>
	  <a href="boat">Boat</a>
	  <a href="restaurants"> Restaurants & Bars</a>
      <a href="activities.html">Atractions & Tours </a>
      <a href="contact">Contact</a>
    </nav>
  </header>

<!--Floating barner /for advertisements -->
<div class="hero-banner-wrapper">
  <section class="hero">
    <h2>Discover DR Congo local Adventure</h2>
    <p>Book hotels and enjoy unforgettable experiences around the DR CONGO </p>
  </section>

  <div class="floating-banner">
    <div class="banner-track">
      <img src="images/pulmankin.jpg" alt="Hotel" />
	  <img src="images/acordl'shi.jpg" alt="Hotel" />
	  <img src="images/mbjmayi1.jpg" alt="Hotel" />
	  <img src="images/kindu1.jpg" alt="Hotel" />
	  
      <img src="images/Muandakcentral.jpg" alt="Beach" />
	  <img src="images/tangplage1.jpg" alt="Beach" />
	  <img src="images/plageklm.png" alt="Beach" />
	  <img src="images/vuedelaplage.jpg" alt="Beach" />
	  
      <img src="images/Beach Resort.jpg" alt="Tourism" />
	  <img src="images/picture.jpg" alt="Tourism" />
	  <img src="images/picture.jpg" alt="Tourism" />
	  <img src="images/picture.jpg" alt="Tourism" />
	  
      <img src="images/galope un chevaal.jpg" alt="Mountains" />
	  <img src="images/gomared.jpg" alt="Mountains" />
	  <img src="images/restin.jpg" alt="Mountains" />
	  <img src="images/picture.jpg" alt="Mountains" />
    </div>
  </div>
</div>

  
<!-- image-gallery -->
  <section class="image-gallery">
	<h2>Popular Hotels & Tours</h2>
	<div class="gallery-grid">
		<div class="gallery-item">
			<img src="images/pulmankin.jpg" alt="Hotel View" />
			<p>Luxury Hotel in Kinshasa</p>
		</div>
		
		<div class="gallery-item">
			<img src="images/acordl'shi.jpg" alt="Hotel View" />
			<p>Luxury Hotel in Lubumbashi</p>
		</div>
		
		<div class="gallery-item">
			<img src="images/mbjmayi1.jpg" alt="Hotel View" />
			<p>Luxury Hotel in Mbujimayi</p> 
		</div>
		
		<div class="gallery-item">
			<img src="images/kolwezilodge1.jpg" alt="Hotel View" />
			<p>Luxury Hotel in Lualaba</p>
		</div>
		
		<div class="gallery-item">
			<img src="images/hoteltcham1.jpg" alt="Beach Resort" />
			<p>Beach Resort in Kalemie</p>
		</div>
		<div class="gallery-item">
			<img src="https://source.unsplash.com/400x300/?beach,resort" alt="Beach Resort" />
			<p>Beach Resort in Moanda</p>
		</div>
		<div class="gallery-item">
			<img src="https://source.unsplash.com/400x300/?tourism" alt="Tour Activity" />
			<p>Congo River Tour in Kisangani</p>
		</div>
		<div class="gallery-item">
			<img src="images/galope un chevaal.jpg"  alt="Mountain Retreat" />
			<p>Mountain Retreat in Goma</p>
		</div>
		<div class="gallery-item">
			<img src="https://source.unsplash.com/400x300/?tourism" alt="Tour Activity" />
			<p>Safari Tour in Kindu</p>
		</div>
		<div class="gallery-item">
			<img src="images/3okapi.jpg"  alt="Mountain Retreat" />
			<p>Visit Okapi in Ituri/ Bunia</p>
		</div>
	</div>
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