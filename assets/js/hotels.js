document.addEventListener('DOMContentLoaded', () => {
  const form = document.getElementById("hotel-search-form");
  const hotelList = document.getElementById("hotel-list");
  const resultsSection = document.querySelector('.search-results');
  const loadingSpinner = document.getElementById("loading-spinner");
  const checkinInput = document.getElementById('checkin');
  const checkoutInput = document.getElementById('checkout');
  const nightCountDisplay = document.getElementById('night-count');
  const viewFavBtn = document.getElementById("view-favorites");

  // 🛌 Update night count
  function updateNightCount() {
    const today = new Date().toISOString().split('T')[0];
    checkinInput.min = today;
    checkoutInput.min = checkinInput.value || today;

    const checkinDate = new Date(checkinInput.value);
    const checkoutDate = new Date(checkoutInput.value);

    if (checkinInput.value && checkoutInput.value && checkoutDate > checkinDate) {
      const nights = Math.ceil((checkoutDate - checkinDate) / (1000 * 60 * 60 * 24));
      nightCountDisplay.textContent = `🛌 You’ve booked ${nights} night${nights > 1 ? 's' : ''}.`;
      nightCountDisplay.style.display = 'block';
    } else {
      nightCountDisplay.textContent = '';
      nightCountDisplay.style.display = 'none';
    }
  }

  checkinInput.addEventListener('change', updateNightCount);
  checkoutInput.addEventListener('change', updateNightCount);

  // 🔍 Trigger hotel search
  form.addEventListener("submit", (e) => {
    e.preventDefault();
    const filters = getFormFilters();
    searchHotels(filters);
  });

  // ❤️ View favorites
  viewFavBtn.addEventListener("click", () => {
    const favorites = JSON.parse(localStorage.getItem("favoriteHotels") || "[]");
    renderHotels(favorites, true);
  });

  // 🧰 Get form filters
  function getFormFilters() {
    const formData = new FormData(form);
    return {
      city: formData.get("city"),
      view: formData.get("view"),
      checkin: formData.get("checkin"),
      checkout: formData.get("checkout"),
      bed_type: formData.get("bed_type"),
      visitors: formData.get("visitors"),
      elevator: formData.get("elevator"),
      amenities: formData.getAll("amenities"),
    };
  }

  // 🌐 Fetch hotels from backend
  function searchHotels(filters) {
    loadingSpinner.classList.remove("hidden");
    hotelList.innerHTML = "";

    fetch("backend/api/search-hotels.php", {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify(filters),
    })
      .then((res) => res.json())
      .then((hotels) => {
        renderHotels(hotels);
      })
      .catch((err) => {
        hotelList.innerHTML = `<p>Error loading hotels. Please try again.</p>`;
        console.error(err);
      })
      .finally(() => {
        loadingSpinner.classList.add("hidden");
        resultsSection.classList.add("visible");
        resultsSection.classList.remove("hidden");
        resultsSection.scrollIntoView({ behavior: 'smooth' });
      });
  }

  // 🧱 Render hotel cards
  function renderHotels(hotels, isFavoriteView = false) {
    hotelList.innerHTML = "";

    if (!hotels || hotels.length === 0) {
      hotelList.innerHTML = "<p>No hotels found for your criteria.</p>";
      return;
    }

    hotels.forEach((hotel) => {
      const isFavorite = isHotelFavorite(hotel.id);

      const card = document.createElement("div");
      card.className = "hotel-tile";
      card.innerHTML = `
        <div class="hotel-header">
          <img src="images/${hotel.image}" alt="${hotel.name}" />
          <h3>${hotel.name}</h3>
          <p class="hotel-city">📍 ${hotel.city}</p>
          <button class="favorite-btn" data-id="${hotel.id}">
            ${isFavorite ? '❌ Remove Favorite' : '⭐ Save Favorite'}
          </button>
        </div>
        <div class="room-details">
          <h4>Room Package</h4>
          <img src="images/${hotel.room_image ?? 'default-room.jpg'}" alt="Room View" class="room-image" />
          <ul class="room-properties">
            <li><strong>View:</strong> ${hotel.view}</li>
            <li><strong>Bed Type:</strong> ${hotel.bed_type}</li>
            <li><strong>Elevator:</strong> ${hotel.elevator}</li>
            <li><strong>Amenities:</strong> ${hotel.amenities.join(', ')}</li>
          </ul>
        </div>
        <div class="hotel-actions">
          <button class="book-btn">Book Now</button>
        </div>
      `;

      const favBtn = card.querySelector(".favorite-btn");
      favBtn.addEventListener("click", () => {
        if (isHotelFavorite(hotel.id)) {
          removeFavoriteHotel(hotel.id);
          favBtn.textContent = "⭐ Save Favorite";
        } else {
          saveFavoriteHotel(hotel);
          favBtn.textContent = "❌ Remove Favorite";
        }
      });

      hotelList.appendChild(card);
    });
  }

  // ✅ Check if hotel is favorite
  function isHotelFavorite(hotelId) {
    const favorites = JSON.parse(localStorage.getItem("favoriteHotels") || "[]");
    return favorites.some(h => h.id === hotelId);
  }

  // 💾 Save hotel to favorites
  function saveFavoriteHotel(hotel) {
    const favorites = JSON.parse(localStorage.getItem("favoriteHotels") || "[]");
    if (!favorites.some(h => h.id === hotel.id)) {
      favorites.push(hotel);
      localStorage.setItem("favoriteHotels", JSON.stringify(favorites));
    }
  }

  // 🗑️ Remove hotel from favorites
  function removeFavoriteHotel(hotelId) {
    let favorites = JSON.parse(localStorage.getItem("favoriteHotels") || "[]");
    favorites = favorites.filter(h => h.id !== hotelId);
    localStorage.setItem("favoriteHotels", JSON.stringify(favorites));
  }
});
