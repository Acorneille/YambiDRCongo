
/*..translations of the site..*/ 
const translations =  {
  
/*..translations of the nav bare..*/ 
en: {
    nav_home: "Home",
    nav_hotels: "Hotels",
    nav_flight: "Flight",
    nav_train: "Train",
    nav_bus: "Bus",
    nav_boat: "Boat",
    nav_restaurants: "Restaurants & Bars",
    nav_activities: "Attractions & Tours",
    nav_contact: "Contact"
  },
  fr: {
    nav_home: "Accueil",
    nav_hotels: "Hôtels",
    nav_flight: "Vols",
    nav_train: "Train",
    nav_bus: "Bus",
    nav_boat: "Bateau",
    nav_restaurants: "Restaurants & Bars",
    nav_activities: "Attractions & Tours",
    nav_contact: "Contact"
  },
  ar: {
    nav_home: "الرئيسية",
    nav_hotels: "الفنادق",
    nav_flight: "الرحلات الجوية",
    nav_train: "القطارات",
    nav_bus: "الحافلات",
    nav_boat: "القوارب",
    nav_restaurants: "المطاعم والحانات",
    nav_activities: "الجولات والمعالم",
    nav_contact: "اتصل بنا"
  },
  zh: {
    nav_home: "首页",
    nav_hotels: "酒店",
    nav_flight: "航班",
    nav_train: "火车",
    nav_bus: "公交",
    nav_boat: "船只",
    nav_restaurants: "餐厅和酒吧",
    nav_activities: "景点和旅游",
    nav_contact: "联系我们"
  },
};
/*flight booking translate*/
const translations = {
  en: {
    flight_title: "Book a Flight",
    label_from: "From:",
    label_to: "To:",
    label_date: "Booking Date:",
    label_time: "Departure Time:",
    btn_search_flight: "Search Flights"
  },
  fr: {
    flight_title: "Réserver un vol",
    label_from: "De:",
    label_to: "À:",
    label_date: "Date de réservation:",
    label_time: "Heure de départ:",
    btn_search_flight: "Rechercher des vols"
  },
  ar: {
    flight_title: "احجز رحلة طيران",
    label_from: "من:",
    label_to: "إلى:",
    label_date: "تاريخ الحجز:",
    label_time: "وقت المغادرة:",
    btn_search_flight: "ابحث عن الرحلات"
  },
  zh: {
    flight_title: "预订航班",
    label_from: "出发地:",
    label_to: "目的地:",
    label_date: "预订日期:",
    label_time: "出发时间:",
    btn_search_flight: "搜索航班"
  }
};

  
/*..translations of the pannel..*/ 
	
  en: {
    site_title: "YAMBIDRCONGO",
    hero_title: "Discover DR Congo local Adventure",
    hero_subtitle: "Book hotels and enjoy unforgettable experiences around the DR CONGO",
    book_now: "Book Now"
  },
  fr: {
    site_title: "YAMBIDRCONGO",
    hero_title: "Découvrez les aventures locales en RDC",
    hero_subtitle: "Réservez des hôtels et vivez des expériences inoubliables en RDC",
    book_now: "Réserver maintenant"
  },
  ar: {
    site_title: "يامبي الكونغو",
    hero_title: "اكتشف مغامرات الكونغو المحلية",
    hero_subtitle: "احجز الفنادق واستمتع بتجارب لا تُنسى في جمهورية الكونغو الديمقراطية",
    book_now: "احجز الآن"
  },
  zh: {
    site_title: "YAMBIDRCONGO",
    hero_title: "探索刚果（金）的本地冒险",
    hero_subtitle: "预订酒店，享受难忘的刚果（金）体验",
    book_now: "立即预订"
  }
};


document.getElementById('language-select').addEventListener('change', function () {
  const lang = this.value;
  document.querySelectorAll('[data-i18n]').forEach(el => {
    const key = el.getAttribute('data-i18n');
    if (translations[lang][key]) {
      el.textContent = translations[lang][key];
    }
  });
});
  
