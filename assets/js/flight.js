// Language translations
const translations = {
  en: {
    flight_title: "Book a Flight",
    label_from: "From:",
    label_to: "To:",
    label_date: "Booking Date:",
    label_time: "Departure Time:",
    btn_search_flight: "Search Flights",
    success_message: "Your flight search has been submitted!"
  },
  fr: {
    flight_title: "Réserver un vol",
    label_from: "De:",
    label_to: "À:",
    label_date: "Date de réservation:",
    label_time: "Heure de départ:",
    btn_search_flight: "Rechercher des vols",
    success_message: "Votre recherche de vol a été soumise !"
  },
  ar: {
    flight_title: "احجز رحلة طيران",
    label_from: "من:",
    label_to: "إلى:",
    label_date: "تاريخ الحجز:",
    label_time: "وقت المغادرة:",
    btn_search_flight: "ابحث عن الرحلات",
    success_message: "تم إرسال بحث الرحلة بنجاح!"
  },
  zh: {
    flight_title: "预订航班",
    label_from: "出发地:",
    label_to: "目的地:",
    label_date: "预订日期:",
    label_time: "出发时间:",
    btn_search_flight: "搜索航班",
    success_message: "您的航班搜索已提交！"
  }
};

// Language switcher
document.getElementById('language-select').addEventListener('change', function () {
  const lang = this.value;
  document.querySelectorAll('[data-i18n]').forEach(el => {
    const key = el.getAttribute('data-i18n');
    if (translations[lang][key]) {
      el.textContent = translations[lang][key];
    }
  });
});

// Flight form submission
<script>
  document.getElementById('trip-type').addEventListener('change', function () {
    const type = this.value;
    document.getElementById('return-segment').style.display = (type === 'roundtrip') ? 'block' : 'none';
    document.getElementById('multi-segments').style.display = (type === 'multicity') ? 'block' : 'none';
  });
</script>

document.getElementById('flight-form').addEventListener('submit', function (e) {
  e.preventDefault();

  const fromCity = document.getElementById('from-city').value;
  const toCity = document.getElementById('to-city').value;
  const date = document.getElementById('flight-date').value;
  const time = document.getElementById('flight-time').value;

  if (!fromCity || !toCity || !date || !time) {
    alert("Please fill in all fields.");
    return;
  }

  // Optional: send data to server or log it
  console.log("Flight Search:", { fromCity, toCity, date, time });

  // Show confirmation
  const lang = document.getElementById('language-select').value;
  alert(translations[lang].success_message || "Flight search submitted!");
});
