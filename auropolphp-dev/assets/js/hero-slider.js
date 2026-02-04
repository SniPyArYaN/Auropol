let heroIndex = 0;
const heroSlider = document.getElementById("heroSlider");
const slides = document.querySelectorAll(".hero-section");

function heroNext() {
  heroIndex = (heroIndex + 1) % slides.length;
  heroSlider.scrollTo({
    left: heroIndex * heroSlider.clientWidth,
    behavior: "smooth"
  });
}

function heroPrev() {
  heroIndex = (heroIndex - 1 + slides.length) % slides.length;
  heroSlider.scrollTo({
    left: heroIndex * heroSlider.clientWidth,
    behavior: "smooth"
  });
}

setInterval(heroNext, 5000);
