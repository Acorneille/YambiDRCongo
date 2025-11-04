document.addEventListener("DOMContentLoaded", () => {
  // 🌐 Language Switcher
  const languageSelect = document.getElementById("language-select");
  const savedLang = localStorage.getItem("lang");

  if (languageSelect) {
    if (savedLang) {
      languageSelect.value = savedLang;
      if (typeof translatePage === "function") {
        translatePage(savedLang);
      }
    }

    languageSelect.addEventListener("change", (e) => {
      const selectedLang = e.target.value;
      localStorage.setItem("lang", selectedLang);
      if (typeof translatePage === "function") {
        translatePage(selectedLang);
      }
    });
  }

  // 🧭 Smooth Scroll for Footer Links
  document.querySelectorAll('footer a[href^="#"]').forEach((link) => {
    link.addEventListener("click", function (e) {
      e.preventDefault();
      const targetId = this.getAttribute("href").substring(1);
      const target = document.getElementById(targetId);
      if (target) {
        target.scrollIntoView({ behavior: "smooth" });
      }
    });
  });
});

