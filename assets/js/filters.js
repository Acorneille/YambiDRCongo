document.addEventListener("DOMContentLoaded", () => {
  const searchInput = document.getElementById("searchInput");
  const hotelList = document.getElementById("hotel-list");
  let hotelsData = [];

  if (searchInput && hotelList) {
    fetch("backend/api/get-hotels.php")
      .then((res) => res.json())
      .then((data) => {
        hotelsData = data;
        renderHotels(data);
      });

    searchInput.addEventListener("input", () => {
      const query = searchInput.value.toLowerCase();
      const filtered = hotelsData.filter(
        (hotel) =>
          hotel.name.toLowerCase().includes(query) ||
          hotel.location.toLowerCase().includes(query)
      );
      renderHotels(filtered);
    });

    function renderHotels(hotels) {
      hotelList.innerHTML = "";
      hotels.forEach((hotel) => {
        const card = document.createElement("div");
        card.className = "hotel-card";
        card.innerHTML = `
          <img src="${hotel.image_url}" alt="${hotel.name}" />
          <h3>${hotel.name}</h3>
          <p><strong>Location:</strong> ${hotel.location}</p>
          <p><strong>Price:</strong> $${hotel.price}</p>
          <p>${hotel.description}</p>
        `;
        hotelList.appendChild(card);
      });
    }
  }
});
