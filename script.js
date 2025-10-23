document.addEventListener("DOMContentLoaded", () => {
  const bars = document.querySelectorAll(".progress-bar");
  setTimeout(() => {
    bars.forEach(bar => {
      const width = bar.getAttribute("data-width");
      bar.style.width = width + "%";
    });
  }, 300); 
});
const openPopup = document.getElementById('openPopup');
const closePopup = document.getElementById('closePopup');
const popupOverlay = document.getElementById('popupOverlay');

openPopup.addEventListener('click', () => {
  popupOverlay.style.display = 'flex';
});

closePopup.addEventListener('click', () => {
  popupOverlay.style.display = 'none';
});

popupOverlay.addEventListener('click', (e) => {
  if (e.target === popupOverlay) {
    popupOverlay.style.display = 'none';
  }
});
