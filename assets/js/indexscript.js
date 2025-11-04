document.addEventListener("DOMContentLoaded", function () {
  // 🔽 Toggle Profile Dropdown
  window.toggleDropdown = function () {
    const dropdown = document.getElementById("profileDropdown");
    dropdown.classList.toggle("show");
  };

  // 🧠 Close dropdown if clicked outside
  document.addEventListener("click", function (e) {
    const avatar = document.querySelector(".avatar-circle");
    const dropdown = document.getElementById("profileDropdown");
    if (dropdown && !avatar.contains(e.target) && !dropdown.contains(e.target)) {
      dropdown.classList.remove("show");
    }
  });

  // 🎟️ Support Ticket Panel Toggle
  const openTicketBtn = document.getElementById("open-ticket-btn");
  const ticketPanel = document.getElementById("ticket-form-panel");
  const closeTicketBtn = document.getElementById("close-ticket-panel");

  openTicketBtn?.addEventListener("click", () => {
    ticketPanel.style.display = "block";
  });

  closeTicketBtn?.addEventListener("click", () => {
    ticketPanel.style.display = "none";
  });

  // 💬 Chatbot Panel Toggle
  const chatbotPanel = document.getElementById("chatbot-panel");
  const closeChatbotBtn = document.getElementById("close-chatbot");

  closeChatbotBtn?.addEventListener("click", () => {
    chatbotPanel.style.display = "none";
  });

  // 🌐 Language Switcher
  const languageSelect = document.getElementById("language-select");
  languageSelect?.addEventListener("change", function () {
    const selectedLang = this.value;
    localStorage.setItem("preferredLanguage", selectedLang);
    // Optional: trigger i18n update logic here
    console.log("Language switched to:", selectedLang);
  });

  // 🖼️ Floating Banner Animation
  const bannerTrack = document.querySelector(".banner-track");
  if (bannerTrack) {
    let scrollSpeed = 1;
    let position = 0;

    const cloneImages = () => {
      const images = bannerTrack.querySelectorAll("img");
      images.forEach(img => {
        const clone = img.cloneNode(true);
        bannerTrack.appendChild(clone);
      });
    };

    cloneImages();

    const animateBanner = () => {
      position -= scrollSpeed;
      bannerTrack.style.transform = `translateX(${position}px)`;
      if (Math.abs(position) >= bannerTrack.scrollWidth / 2) {
        position = 0;
      }
      requestAnimationFrame(animateBanner);
    };

    animateBanner();

    bannerTrack.addEventListener("mouseenter", () => scrollSpeed = 0);
    bannerTrack.addEventListener("mouseleave", () => scrollSpeed = 1);
  }

  // 💬 Chat Message Handler
  window.sendChatMessage = function () {
    const input = document.getElementById("chat-input");
    const messages = document.getElementById("chat-messages");
    const text = input.value.trim();
    if (text) {
      const msg = document.createElement("div");
      msg.className = "chat-message user";
      msg.textContent = text;
      messages.appendChild(msg);
      input.value = "";
      // Optional: send to backend or bot logic
    }
  };