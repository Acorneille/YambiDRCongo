document.addEventListener("DOMContentLoaded", () => {
  const bannerTrack = document.querySelector(".banner-track");
  if (bannerTrack) {
    const clone = bannerTrack.innerHTML;
    bannerTrack.innerHTML += clone;

    bannerTrack.style.display = "flex";
    bannerTrack.style.animation = "scrollBanner 180s linear infinite";

    const style = document.createElement("style");
    style.innerHTML = `
      @keyframes scrollBanner {
        0% { transform: translateX(0); }
        100% { transform: translateX(-50%); }
      }
    `;
    document.head.appendChild(style);
  }
});
